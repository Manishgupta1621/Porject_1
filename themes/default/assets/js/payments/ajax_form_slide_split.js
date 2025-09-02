//change_payment_type
// function change_payment_type(payment_type_value,type=''){
	// $("#payment_check_option").hide();
	// $("#splitcheck").hide();
	
	// if(payment_type_value == PAYMENT_TYPE_CHECK){		
		// $("#payment_check_option").show();
		// $("#splitcheck").show();
	// }
	// $("#account_payment_id option").show();
	// (type=='')?AccountPaymentTypeSelectionExpense(payment_type_value):AccountPaymentTypeSelectionClient();
// }

//account selection
// var selectedIndex=0;
	// function AccountPaymentTypeSelectionClient(){
		// $('.jobcapperAccountJob').hide();
		// $("#account_payment_id option").each(function(){
			// var currentText=$(this).text().toLowerCase();
			// if(currentText.indexOf('undeposited funds')>=0 || $(this).val()==GLOBALACCOUNTID){
				// $(this).show();
				// if($(this).data('category')=='Undeposited Funds'){
					// selectedIndex=$(this).val();
				// }
				
			// }
		// });
		// $("#account_payment_id").val(selectedIndex);
		// selectedIndex=0;
	// }
	
var selectedIndexExpense=0;
	function AccountPaymentTypeSelectionExpense(payment_type_value){
	
		$('.jobcapperAccountJob').hide();
		$("#account_payment_id option").each(function(){
			var currentText=$(this).text().toLowerCase();
			switch(payment_type_value){
				case '1':
				case '6':
				console.log('here');
				if(($(this).data('type')=='Asset') && ($(this).data('category')=='Bank')){
					$(this).show();
					if(selectedIndexExpense==0){
						selectedIndexExpense=$(this).val();
					}
				}
				break;
				case '2':
				if(currentText.indexOf('cash')>=0 || currentText.indexOf('undeposited funds')>=0){
					$(this).show();
					if($(this).data('category')=='Cash'){
						selectedIndexExpense=$(this).val();
					}
				}
				break;
				case '3':
				if(($(this).data('category')=='Credit Card') || ($(this).data('category')=='Accounts Payable' && $(this).data('type')=='Liability')){
					$(this).show();
					if(currentText.indexOf('accounts payable')>=0){
						selectedIndexExpense=$(this).val();
					}
				}
				break;
				case '4':
				if(($(this).data('type')=='Asset') && ($(this).data('category')=='Bank')){
					$(this).show();
					if(selectedIndexExpense==0){
						selectedIndexExpense=$(this).val();
					}
				}
				break;
				case '5':
				if(($(this).data('type')=='Asset') && ($(this).data('category')=='Bank')){
					$(this).show();
					if(selectedIndexExpense==0){
						selectedIndexExpense=$(this).val();
					}
				}
				if(currentText.indexOf('accounts payable')>=0){
					$(this).show();
				}
				break;
			}
		});
		$("#account_payment_id").val(selectedIndexExpense);
		selectedIndexExpense=0;
	}

//getEmpType
function getEmpType(empid){
  	$.ajax({ type: "POST",
		url:jobCapperBaseUrl+"payments/getRecipient/"+empid,
		data: {emptype : empid},
		success: function(resp){
			$('#People_div').html(resp);
		}
	}); 
 }
 $(document).ready(function (){
	$("#payment_category").chosen({search_contains: true});
	validateDirection('Received');
	$("#top_balance").html($("#bottom_balance").html());
	$('[data-toggle="tooltip"]').tooltip();
	defaultAccount(GLOBALACCOUNTID);
	
	
	$("#start_date").datepicker();
	$( "#start_date" ).datepicker( "option", "dateFormat", "mm/dd/y" );
	$("#end_date").datepicker();
	$( "#end_date" ).datepicker( "option", "dateFormat", "mm/dd/y" );
	$("#payment_date_edit").datepicker();
	$( "#payment_date_edit" ).datepicker( "option", "dateFormat", "mm/dd/y" );
	$("#accountDate").datepicker();
	$( "#accountDate" ).datepicker( "option", "dateFormat", "mm/dd/y" );
	//set default date to today for expense slide
	
	// Bottom Search Box
	$("#start_date_bottom").datepicker();
	$( "#start_date_bottom" ).datepicker( "option", "dateFormat", "mm/dd/y" );
	$("#end_date_bottom").datepicker();
	$( "#end_date_bottom" ).datepicker( "option", "dateFormat", "mm/dd/y" );
	$("#payment_date_edit_deposit").datepicker();
	$("#payment_date_edit_deposit").datepicker("option", "dateFormat", "dd/mm/y");
	$("#payment_date_edit_deposit").datepicker('setDate', 'today');
	
	if(showSearch==1){
		$( "#SearchFormArea" ).show();
		$( ".advance-search" ).hide();
	}else{
		$( "#SearchFormArea" ).hide(); 
	}
	//open-AddDialog click
	$(document).on("click", ".open-AddDialog", function () {
		$("#actionType").val("add");
  		$("#payment_category").val('');
        $("#payment_date_edit").val('');
        $("#amount").val('$0.00');
		$("#payment_type").val('');
		$("#Check").val('');
		$("#direction").val('');
		$("#note").val('');
		$("#myModalLabel").html("Add Transaction");
		$("#payment_id").val('');
		if($("#accountOptionID").val() == 'All') {
			$("#account_payment_id").val('');
		}else {
			$("#account_payment_id").val($("#accountOptionID").val());
		}
	});
	
	//redbtn click
	$('.redbtn').click( function() {
		hideRightSlide();
	});
	
	//QuickPaymentAddSave for add and edit
	$('#QuickPaymentAddSave').click( function() {
		var th=$(this);
		var paymentSubmitType='Expense';
		if($(th).parents('.show_right_panel').find('.panel_title').hasClass('add_income')){
			paymentSubmitType='Income';
		}
		var currentActionType=$('.right_panel.show_right_panel #payment_data_form #actionType').val();
		var currentPaymentId=$('.right_panel.show_right_panel #payment_data_form #payment_id').val();
		var payment_category=$('.right_panel.show_right_panel #payment_data_form #payment_category').val();
		payment_category=(payment_category=='')?$('.right_panel.show_right_panel #payment_data_form #paymentCategoryValue').val():payment_category;
		var payment_date_edit = $( "#payment_date_edit").val();
		var amount = $("#amount").val();
		var payment_type = $( "#payment_type").val();
		var Check = $( "#check").val();
		var direction = $("#direction").val();
		var note = $("#note").val();
		var account_payment_id = $("#account_payment_id").val();
		var entity_name = $("#entity_name").val();
		if(entity_name == ''){
			$('#entity_name').css('border-color','red');
			return false;
		}else{
			$('#entity_name').css('border-color','');
		}
		
		if(account_payment_id == ''){
			$('#account_payment_id').css('border-color','red');
			return false;
		}else{
			$('#account_payment_id').css('border-color','');
		}
		console.log(payment_category);
		if(payment_category == ''){
			$('#payment_category').css('border-color','red');
			return false;
		}else{
			$('#payment_category').css('border-color','');
		}
		
		if(amount == ''){
			$('#amount').css('border-color','red');
			return false;
		}else{
			$('#amount').css('border-color','');
		}
		
		if(payment_type == ''){
			$('#payment_type').css('border-color','red');
			return false;
		}else{
			$('#payment_type').css('border-color','');
		}
		if(payment_type == '1'){
			if (Check=='') {
				$('#check').css('border-color','red');
				$( "#check" ).focus();
				return false;
			}else{
				$('#check').css('border-color','');
			}
		}else {
			$('#payment_check_option').hide();
		} 
		var UndepositAccountVerify=$('#account_payment_id option[value="'+account_payment_id+'"]').text().toLowerCase().indexOf('undeposited funds');
		var paymentStatus='NULL';
		if(UndepositAccountVerify>=0){
			paymentStatus='deposit-pending';
		}
		$.ajax({    
		type: "POST",
		data: $("#payment_data_form").serialize()+ "&paymentSubmitType="+paymentSubmitType+"&payment_category="+payment_category,
         url:  jobCapperBaseUrl+"payments/save_payment",
          datatype: "text/html",					
          success: function(resp){
				getAccountPayments();
				
			}
        });
		hideRightSlide();
	});
	
	if(typeof $('#totalDepositAmountSubmission').val()!='undefined'){
		$('#undeposit_total_amount').text("$"+$('#totalDepositAmountSubmission').val());
	}else{
		$('#undeposit_total_amount').text("$0.00");
	}
	
	//payment list table td
	$(".paymentListTable td").click(function(){
		var cid = $(this).attr('id');	 
		if(cid!="" && cid!=undefined){
			$('.right_panel.show_right_panel div.container').remove();
			showRightSlide();
			$('.right_panel.show_right_panel h1.panel_title').text('View Payment');
			var viewUrl=jobCapperBaseUrl+'view-payment/'+cid;
			paymentViewClient(viewUrl);
		}
	});
	
	//paymentViewClient ajax request
	function paymentViewClient(ur){
		$.ajax({
  			url : ur,
  			datatype: "text/html",
			success: function( data ) {
				var html=$.parseHTML(data);
				var viewHTML=$(html).find('#jobCapperPaymentView').html();
				$('.panel_title').after("<div class='container'>"+viewHTML+"</div>");
				$('#loading-jobcapper-slide').fadeOut(1000);
				
			}
  		});
	}
	
	//SearchFormShow
	$( "#SearchFormShow, .shprc" ).click(function() {
		$( "#SearchFormArea" ).slideToggle( "slow" );	
		$( ".advance-search" ).slideToggle("slow" );			
	});
	
	//SearchFormHide SearchCancel
	$( "#SearchFormHide, .shprc,.SearchCancel" ).click(function() {
		$( "#SearchFormArea" ).slideToggle( "slow" );			
		if(showSearch==0){
			$( ".advance-search" ).slideToggle("slow" );
		}else{
			$( ".advance-search" ).slideDown();
		}		
	});
	
	//condition showSearchBottom
	if(showSearchBottom==1){
		$( "#SearchFormAreaBottom" ).show();
		$( ".advance-search-bottom" ).hide();
	}else{
		$( "#SearchFormAreaBottom" ).hide(); 
	}
	
	//SearchFormShowBottom
	$( "#SearchFormShowBottom,.SearchFormShowBottom" ).click(function() {
		$( "#SearchFormAreaBottom,.SearchFormShowBottom" ).slideToggle( "slow" );
		$( ".advance-search-bottom" ).slideToggle("slow" );
		$('html,body').animate({ scrollTop: $("#SearchFormBottom,.SearchFormBottom").offset().top},'slow');
	});
	
	//SearchFormHideBottom SearchCancelBottom
	$( "#SearchFormHideBottom,.SearchFormHideBottom .shprc,.SearchCancelBottom" ).click(function() {
		$( "#SearchFormAreaBottom,.SearchFormHideBottom" ).slideToggle( "slow" );	
		if(showSearchBottom==0){
			$( ".advance-search-bottom" ).slideToggle("slow" );				
		}else{
			$( ".advance-search-bottom" ).slideDown();
		}
	});
	
	// AutoComplete Job Name
	$('.job_name').autocomplete({
		source: function( request, response ) {
			$.ajax({
				url : jobCapperBaseUrl+'jobs/autocomplete/',
				dataType: "json",
				method: 'post',
				data: { job_name: request.term},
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
			$('.job_no').val(ui.item.data.JobNumber);		
		}		      	
	});
	
	//catcomplete widget
	$.widget( "custom.catcomplete", $.ui.autocomplete, {
		_create: function() {
			this._super();
			this.widget().menu( "option", "items", "> :not(.ui-autocomplete-category)" );
		},
		_resizeMenu: function() { },
		_renderMenu: function( ul, items ) {
			var that = this,
			currentCategory = "";
			$.each( items, function( index, item ) {
				item.category =  item.data.category;
				var li;
				if ( item.category != currentCategory ) {
					ul.append( "<li class='ui-autocomplete-category " + item.category + "'>" + item.category + "</li>" );
					currentCategory = item.category;
				}
				li = that._renderItemData( ul, item );
				if ( item.category ) {
					li.attr( "aria-label", item.category + " : " + item.label );
				}
			});
		},
		_renderItem: function( ul, item ) {
			return $( "<li>" )
			.addClass(item.category)
			.attr( "data-value", item.value )
			.append( $( "<a>" ).text( item.label ) )
			.appendTo( ul );
		}
	});
	
	//entity_name catcomplete
	$('.entity_name').catcomplete({
		source: function( request, response ) {
			$.ajax({
				url : jobCapperBaseUrl+'payments/entity_autocomplete/',
				dataType: "json",
				method: 'post',
				data: { entity_name: request.term},
				success: function( data ) {
					response( $.map( data, function( item ) {
						return {
							label: item.label  ,
							value: item.label ,
							data : item
						}
					}));
				}
			});
		},
		autoFocus: true,	      	
		minLength: 0,
		select: function( event, ui ) {	
			$('.entity_id').val(ui.item.data.EntityID);		
		},
		create: function () {},
		change: function (event, ui) {
			if (ui.item === null) {              
              $('#entity_id').val('');
			}
		}
		
	});
	
	// AutoComplete Reciepent
	$('.reciepent').autocomplete({
		source: function( request, response ) {
			$.ajax({
				url : jobCapperBaseUrl+'payments/autocomplete/',
				dataType: "json",
				method: 'post',
				data: { recipent_name: request.term},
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
			$('.job_no').val(ui.item.data.JobNumber);		
		},
	});
	
	getAccountPayments();//call internal method
	
	//payout things
	$('#payment_payout_amount').hide();
	totalPayoutAmountSubmission=$('#totalPayoutAmountSubmission').val();
	if(totalPayoutAmountSubmission>0){
		totalPayoutAmountSubmission=parseFloat(totalPayoutAmountSubmission).toFixed(2);
	}else{
		totalPayoutAmountSubmission=0.00;
	}
	$('#payout_total_amount').text("$"+totalPayoutAmountSubmission);
	if($('#payout_total_amount').text().replace("$","")<=0){
		$('#makePayoutSubmission').hide();
	}
	
	//nav li a click
	$("#nav li a").click(function() {
		$("#ajax_content_payment").empty().append("<div id='loading'><img src='"+SITE_THEME+"/default/assets/img/ajax-loader.gif' alt='Loading' /></div>");
		$("#nav li a").removeClass('active');
		$("#nav li").removeClass('active');
		$(this).addClass('active');
		$(this).parent().addClass('active');
        $.ajax({ 
			url: this.href,		
			method: 'post',
			data: {pagetype: "ajax"},
			success: function(html) {
				$("#ajax_content_payment").empty().append(html);
			}
		});
		return false;
    });
	$('.accountOptionID').parents('li').hide();
	$('.accountOptionID option[value="'+GLOBALACCOUNTID+'"]').attr('selected','selected');
	PaymentAccountType();
	
	
	
 });
 
 //deletePayment
function deletePayment(url='') {
	if (confirm("Are you sure you want to delete this payment?")) {
		$.ajax({
			url:url,
			datatype:'text/html',
			success:function(response){
				if(response=='deleted'){
					getAccountPayments();
				}
			}
		});
		return false;
	}
	return false;
}

 //deletePayment
function AuthenticatePayment(url='',resid='') {
	if (confirm("Are you sure you want to Authenticate this payment?")) {
		
		
		
		$.ajax({
			url:url,
			datatype:'json',
			success:function(response){
			
			var response=$.parseJSON(response);
				if(response.status=='changed'){
					//console.log(response.OpenSplitCheck);
					console.log($('#hildbtn_'+resid).length);
					if(response.OpenSplitCheck == 'close' ){
					
					//payments/authpayment?payid=".$payment['PaymentID']."&action=open&accountid=".$AccountID;
					$('#hildbtn_'+resid).html('<a href="javascript:void(0)" onclick="return AuthenticatePayment(\''+jobCapperBaseUrl+'payments/authpayment_split?payid='+response.ID+'&action=open\','+response.ID+')" class="authAction btn GreenAuthBtn smallbtn btn-action" title="Authenticate">Authenticated</a>');
					}else{
					$('#hildbtn_'+resid).html('<a href="javascript:void(0)" onclick="return AuthenticatePayment(\''+jobCapperBaseUrl+'payments/authpayment_split?payid='+response.ID+'&action=close\','+response.ID+')" class="authAction btn yellowbtn smallbtn btn-action" title="Unauthenticate">&nbsp;Authenticate&nbsp; </a>');
					}
					
					
					//<a href="javascript:void(0)" onclick="return AuthenticatePayment(\''+jobCapperBaseUrl+'payments/authpayment_split?payid='+tdata.PaymentID+'&action=open\','+tdata.PaymentID+')" class="authAction btn GreenAuthBtn smallbtn btn-action" title="Authenticate">Authenticated</a>
					
					/* $.ajax({
						type:'post',
						url:jobCapperBaseUrl+'payments/getPaymentRec',
						data:{paymentId:paymentId},
						datatype:'text/html',
						success:function(response){
							if(response=='deleted'){
								//pastDepositListing();
								//resetUndeposit();
							}
						}
					}); */
					//getSplitAccountPayments();
					//getAccountPayments();
				}else{
				alert(response);
				}
			}
		});
		return false;
	}
	return false;
}


//Move Payment
function MoveAuthenticatePayment(url='') {
	if (confirm("Are you sure you want to Authenticate this payment?")) {
		
		
		if($("#CheckNumVal").val()!=''){
		
		$.post(jobCapperBaseUrl+"payments/isexistchecknum",{'checknum':$("#CheckNumVal").val()},function(data){
		
		if(data){
			if(confirm(data)){
				
				$.ajax({
					url:url,
					data:{checknum:$("#CheckNumVal").val()},
					datatype:'text/html',
					success:function(response){
						if(response=='changed'){
							getAccountPayments();
						}else{
						alert(response);
						}
					}
				});
			}

		}else{
		
			$.ajax({
				url:url,
				datatype:'text/html',
				data:{checknum:$("#CheckNumVal").val()},
				success:function(response){
					if(response=='changed'){
						getAccountPayments();
					}else{
					alert(response);
					}
				}
			});
		
		}
		
		});
		
		}else{
		alert('Please enter checknum value');
		return false;
		}
		
		return false;
	}
	return false;
}


//trasfer_fund
function trasfer_fund(){   
	$('#ajax_account_form').modal('show');		
}

//paymentAction
function paymentAction(targetID,pageaction,objectID,typeVal){
	$('#ajax_payment_form').modal('show');
	$('#ajaxpageFrom').val(targetID);
}

//defaultAccount
function defaultAccount(AccountID){
    if(AccountID == 'All' || AccountID == 'pending' || AccountID == 'cash' ){
		var accountFunction = "";			
			$("#edit_account").attr("onclick", accountFunction);
			$("#edit_account").hide();
	}else {
		var accountFunction = "edit_account_section('"+AccountID+"')";			
		$("#edit_account").attr("onclick", accountFunction);
		$("#edit_account").show();
	}	
	if(AccountID!=UndepositedID){
		var TransferFund = 'TransferFund';
		$(".doAction option[value=" + TransferFund + "]").hide();
		$(".doAction option[value=" + addtopayout + "]").hide();
		var value=$("#accountOptionID option[value='" + AccountID + "']").text();
		var value=value.toLowerCase();
		if(value.indexOf('account payable')>=0){
			$(".doAction option[value=" + addtopayout + "]").show();
		}
	}else{
		$(".doAction option[value=" + addtodeposit + "]").show();
	}
}


//delete payment common slide
	// function deleteSlidePayment(th,url){
		// /* if(IsSubscriptionOver == 'yes') {
			// $('#subscriptionOverMessage').modal('show');       
			// return false;
		// } */
		// if (confirm("Are you sure you want to delete this payment?")) {
			// $.ajax({
				// url:url,
				// success: function(data,textStatus, xhr)
				// {
					// if(xhr.status==200){
						// var total=$(th).parents('table').prev('.modified_head').find('.view-job-payment-list-span').text();
						// console.log(total);
						// var currentTotal=$(th).parent().prev().text().replace("$", "");
						// if(currentTotal.indexOf('(Refund)')>=0){
							// currentTotal=currentTotal.replace('(Refund)','');
							// currentTotal="-"+Math.abs(currentTotal);
						// }
						// console.log(currentTotal);
						// if(Number(currentTotal)>Number(total)){
							// var total=Number(currentTotal.replace(',',''))-Math.abs(Number(total.replace(',','')));
						// }else{
							// var total=Number(total.replace(',',''))-Math.abs(Number(currentTotal.replace(',','')));
						// }
						// $(th).parents('table').prev('.modified_head').find('.view-job-payment-list-span').text(((!isNaN(parseFloat(total)))?parseFloat(total).toFixed(2):'0.00'));
						// $(th).parents('tr').remove();
					// }
					// //viewLeftJob();
				// }     
			// });
		// }
		// return false;
	// }
	
	
	
//accountOption
function accountOption(AccountID ){
	GLOBALACCOUNTID=AccountID;
	window.location.href=jobCapperBaseUrl+"payments/index?AccountID="+AccountID;
}

function format ( d ) {
	
	console.dir(d.splt.length);
	//console.dir(d);
	//alert(d.splt.length);
	var totamount = '';
	$(d.splt).each(function(is, tdata){
	totamount = Number(totamount)+Number(tdata.Amount);
	});
	
	var indtata = 	'';
	if(d.splt.length>0){
	indtata = '<table width="100%" cellspacing="0" cellpadding="0" class="common_table" id="laborpayment">';
	indtata += '<thead class="modified_head">';
	indtata += '<tr class="header">';
	indtata += '<th class="col-md-20">Date</th>';
	indtata += '<th class="col-md-20">Check </th>';
	
	indtata += '<th>Notes</th>';
	
	if(totamount!=''){
	indtata += '<th>$'+totamount.toFixed(2)+'</th>';
	}else{
	indtata += '<th>Amount</th>';
	}
	indtata += '<th>Authenticate</th>';
	indtata += '<th>Option</th>';
	indtata += '</tr>';
	indtata += '</thead>';
	indtata += '<tbody id="laborPaymentBody">';
		
	var displaychild = '';
	$(d.splt).each(function(is, tdata){
	
	//console.dir(tdata);
	
	if(tdata){
	displaychild = 1;
	indtata += '<tr>'+
        '</tr><tr>'+
        ' <td class="col-md-20">'+tdata.Date+'</td>'+
        ' <td class="col-md-20">'+tdata.CheckNum+' </td>'+
        ' <td>'+tdata.Note+'</td>'+
        ' <td>'+tdata.Amount+'</td>';
		
		if(tdata.OpenSplitCheck == 'close' ){
		//payments/authpayment?payid=".$payment['PaymentID']."&action=open&accountid=".$AccountID;
		indtata += ' <td id="childbtn_'+tdata.PaymentID+'" ><a href="javascript:void(0)" onclick="return AuthenticatePayment(\''+jobCapperBaseUrl+'payments/authpayment_split?payid='+tdata.PaymentID+'&action=open\','+tdata.PaymentID+')" class="authAction btn GreenAuthBtn smallbtn btn-action" title="Authenticate">Authenticated</a> </td>';
		}else{
		indtata += ' <td id="childbtn_'+tdata.PaymentID+'" ><a href="javascript:void(0)" onclick="return AuthenticatePayment(\''+jobCapperBaseUrl+'payments/authpayment_split?payid='+tdata.PaymentID+'&action=close\','+tdata.PaymentID+')" class="authAction btn yellowbtn smallbtn btn-action" title="Unauthenticate">&nbsp;Authenticate&nbsp; </a> </td>';
		}
		
		
        indtata += ' <td> <a class="editAction" title="Edit payment" href="'+jobCapperBaseUrl+'view-job/'+d.jobid+'?action=editpayment&paymentid='+tdata.PaymentID+'&paymenttype='+tdata.EntityType+'" ><span class="fa fa-edit table_ico yellow_ico"></span></a>'+
        '<a title="Delete payment" class="deleteAction" onclick="deleteSlidePayment(this,\''+jobCapperBaseUrl+'jobpayment/delete_spilit_payment/'+tdata.PaymentID+'?from=viewjob&param=\')"><span class="fa fa-close table_ico red_ico"></span></a>'+
        '<a href="javascript:void(0);" title="Delete payment" class="deleteAction" onclick="deleteSlidePayment(this,\''+jobCapperBaseUrl+'jobpayment/delete_spilit_payment/'+tdata.PaymentID+'?from=viewjob&param=9&paymentalso=yes\')"><span class="fa fa-close table_ico red_ico"></span></a>'+
        ' </td>'+
        '</tr>';
	}
	//console.dir(tdata);
	
	
	});
	 
	
    indtata += '</tbody>'+
        ' </table> ';
		
	
	}
	if(displaychild==1){
	return	indtata;
	}
	return true;
	
}

/*
	getAccountPayments
	This method is used for getting payment according to account id
*/
function getSplitAccountPayments(){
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
    dt.on( 'draw', function () {
	
        $.each( detailRows, function ( i, id ) {
			//alert('tes');
			//var row1 = dt.row( tr );
			//var setarr = this.data();
			//console.dir(setarr.splt);
			
            $('#'+id+'.details-control').trigger( 'click' );
        } );
    } );
		
		
		
		
		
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




/*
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
    dt.on( 'draw', function () {
	
        $.each( detailRows, function ( i, id ) {
			//alert('tes');
			//var row1 = dt.row( tr );
			//var setarr = this.data();
			//console.dir(setarr.splt);
			
            $('#'+id+'.details-control').trigger( 'click' );
        } );
    } );
		
		
		
		
		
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





/*
	updateAccountBalance
	This method is for updating account balance according to account id
*/
function updateAccountBalance(balance){
	var accountText=$("#accountOptionID option[value='"+GLOBALACCOUNTID+"']").text();
	var accountTexts=accountText.split("(");
	$("#accountOptionID option[value='"+GLOBALACCOUNTID+"']").text(accountTexts[0]+"($"+balance+")");	
}


	
//deleteDepositPayment
function deleteDepositedPayment(th,paymentId){
	
	if(confirm('Do you want delete record')){
	$(th).parents('tr').remove();
	
	$.ajax({
		type:'post',
		url:jobCapperBaseUrl+'payments/deleteDepositedPayment',
		data:{paymentId:paymentId},
		datatype:'text/html',
		success:function(response){
			if(response=='deleted'){
				//pastDepositListing();
				//resetUndeposit();
			}
		}
	});
	}
}


/*
	getPaymentHtml
	This method is for generating new html with data and html for  table
*/
function getPaymentHtml(singlePayment){
	var PaymentID=singlePayment.PaymentID;
	
	//each of table td not include action td
	$("#paymentRowHtml td:not(.Actions)").each(function(){
		var tdClass=$(this).attr('class');
		var tdId=tdClass+"-"+PaymentID;
		switch(tdClass){
			case 'Checkbox':
				$(this).attr('id',tdId);
				$(this).find('input').val(PaymentID);
			break;
			case 'Date':
				$(this).attr('id',tdId);
				$(this).html(singlePayment.Date);
			break;
			case 'PaymentCategoryName':
				$(this).attr('id',tdId);
				$(this).html(singlePayment.PaymentCategoryName);
			break;
			case 'PeopleName':
				$(this).attr('id',tdId);
				$(this).html(singlePayment.PeopleName);
			break;
			case 'CheckNum':
				$(this).attr('id',tdId);
				$(this).html(singlePayment.CheckNum);
			break;
			case 'Job':
				$(this).attr('id',tdId);
				$(this).html(singlePayment.Job);
			break;
			case 'ClientName':
				$(this).attr('id',tdId);
				$(this).html(singlePayment.ClientName);
			break;
			case 'Amount':
				$(this).attr('id',tdId);
				$(this).html(singlePayment.Amount);
			break;
			case 'BalanceAmount':
				$(this).attr('id',tdId);
				$(this).html(singlePayment.BalanceAmount);
			break;
		}
	});
	var viewLink=jobCapperBaseUrl+"view-job/"+singlePayment.JobBaseID;
	var deleteLink=jobCapperBaseUrl+"payments/delete/"+PaymentID;
	
	//each of table td.action
	$("#paymentRowHtml td.Actions a").each(function(){
		switch($(this).attr('title')){
			case 'View Job':
				if(singlePayment.JobBaseID!="" && singlePayment.JobBaseID!=null){
					$(this).attr('href',viewLink);
					$(this).css('opacity','1');
				}else{
					$(this).css('opacity','0');
				}
			break;
			case 'Edit Payment':
				$(this).data('id',PaymentID);
				if(singlePayment.PeopleName=='Deposit'){
					if(singlePayment.EntityType=='DEP' || singlePayment.ParentID!=''){
						var ParentPaymentID=singlePayment.ParentID;
						if(singlePayment.EntityType=='DEP'){ ParentPaymentID=PaymentID; }
						$(this).attr("href",jobCapperBaseUrl+"payments/index?AccountID=10004.000001&deposit=1&pid="+ParentPaymentID);
						$(this).removeAttr("onclick");
						$(this).removeAttr("data-target");
						$(this).removeAttr("data-toggle");
					}else{
						$(this).attr("href","javascript:void(0)");
						$(this).removeAttr("onclick");
					}
				}else{
					$(this).attr("href","javascript:void(0)");
					$(this).attr("onclick","edit_payment_section('"+PaymentID+"')");
				}
				
			break;
			case 'Delete Payment':
				if(singlePayment.PeopleName=='Deposit'){
					$(this).attr("href",jobCapperBaseUrl+"payments/index?AccountID=10004.000001&ddelete=1&pid="+PaymentID);
					$(this).removeAttr("onclick");
				}else{
					$(this).attr("onclick","deletePayment('"+deleteLink+"')");
					$(this).attr("href","javascript:void(0)");
				}
			break;
		}
	});
	return $("#paymentRowHtml tbody").html();
}

var selectedDepositIndex=0;
//hideAccountOptions
function hideAccountOptions(element){
	$('#'+element+' option').each(function(){
		var value=$(this).text();
		var value=value.toLowerCase();
		if(value.indexOf('cash')>=0 || value.indexOf('undeposited funds')>=0 || value.indexOf('account payable')>=0 || value.indexOf('inventory')>=0){
			$(this).hide();	
		}else{
			if(selectedDepositIndex==0){
				selectedDepositIndex=$(this).index();
			}
		}
	});
	$('#'+element).prop('selectedIndex', selectedDepositIndex);
}

//make payout
function paymentActionPayout(targetID,pageaction,objectID,typeVal){
	$('.right_panel h1.panel_title').text('Make Payout');
	showRightSlide();
	$('#loading-jobcapper-slide').fadeOut(1000);
	$('#payment_data_form_payout').show();
	$('#makePayoutSubmission').show();
	$('form#payment_data_form_payout #payment_data_form_container').hide();
	$('.payment_expense').show();
	$('.payment_revenue').hide();
	$('#ajaxpageFrom').val(targetID);
	
	$('#direction').attr('disabled',false);
}

//for deposit,payout and clear payment checkbox
function jobCapperPaymentFilter(th,filterIndex){
	window.location.href=current_url+"?AccountID="+GLOBALACCOUNTID+"&"+filterIndex+"=1"
	return false;
}


//paymentAction
function paymentAction(targetID,pageaction,objectID,typeVal){
	
	$("#account_payment_id option").show();
	$('.right_panel h1.panel_title').text('Add Expense');
	$('.right_panel h1.panel_title').removeClass('add_income');
	$('#payment_data_form .slider_content_refund').show();
	
	if(typeVal=='Income'){  
		$('.right_panel h1.panel_title').text('Add Income');
		$('.right_panel h1.panel_title').addClass('add_income');
		$('#payment_data_form').find('.slider_content_refund').hide();
		$('#payment_data_form').find('#payment_type').attr("onchange","change_payment_type(this.value,'client')");
		change_payment_type('1','client');
		$("#payment_category option:contains('Other Income')").attr('selected','selected');
		$('#payment_category option').hide();
		$('#payment_category option.payment_Income').show();
		}else{
		$('#payment_category option').show();
		$('#payment_category option.payment_Income').hide();
		change_payment_type('1');
		$('#payment_data_form').find('#payment_type').attr("onchange","change_payment_type(this.value)");
		}
		$('#payment_data_form').find('#payment_category').trigger('chosen:updated');
		var paymentCategoryValue=$('#payment_data_form').find('#payment_category').val();
		$('#paymentCategoryValue').val(paymentCategoryValue);
	
	showRightSlide();
	$('#loading-jobcapper-slide').fadeOut(1000);
	$('#payment_data_form').show();
	$('.payment_expense').show();
	$('.payment_revenue').hide();
	$('#ajaxpageFrom').val(targetID);
	$('#entity_name').focus(); 
	
	setTimeout(function(){
		$("#payment_date_edit").datepicker().datepicker("setDate", new Date());
		$('#payment_data_form').find('#payment_type').val('1');
		if(typeVal=='Income'){
			var selectedValue;
			$("#account_payment_id option").each(function(){
				var currentText=$(this).text().toLowerCase();
				if(currentText.indexOf('undeposited funds')>=0 || $(this).val()==GLOBALACCOUNTID){
					$(this).show();
					if($(this).data('category')=='Undeposited Funds'){
						selectedValue=$(this).val();
					}
					
				}
			});
			$('#payment_data_form').find("#account_payment_id").val(selectedValue);
			
			
		}
	},1000);
}


var OTHERAMOUNTSELECT=0;
//payout other balance
function payoutPayOther (){
	$('#payment_payout_amount').fadeIn(); 
	$('#makePayoutSubmission').show();
	$('div#payment_payout_amount input#amount').val('$0.00');
	OTHERAMOUNTSELECT=1;
}


//payout other balance
function payoutPayBalance (){
	$('#payment_payout_amount').fadeOut();
	$('#makePayoutSubmission').show();
	$('#payout_total_amount').text("$"+totalPayoutAmountSubmission);
	OTHERAMOUNTSELECT=0;
}

//ajaxindicatorstart
function ajaxindicatorstart(text){
	if(jQuery('body').find('#resultLoading').attr('id') != 'resultLoading'){
		jQuery('body').append('<div id="resultLoading" style="display:none"><div><img src="'+JS_SITE_THEME+'default/assets/img/ajax-loader.gif"><div>'+text+'</div></div><div class="bg"></div></div>');	
	}
	jQuery('#resultLoading').css({'width':'100%','height':'100%','position':'fixed','z-index':'10000000','top':'0','left':'0','right':'0',			'bottom':'0','margin':'auto'});
	jQuery('#resultLoading .bg').css({ 'background':'#000000','opacity':'0.7','width':'100%','height':'100%','position':'absolute','top':'0'});		
	jQuery('#resultLoading>div:first').css({'width': '250px','height':'75px','text-align': 'center','position': 'fixed','top':'0','left':'0','right':'0','bottom':'0','margin':'auto','font-size':'16px','z-index':'10','color':'#ffffff'});
	jQuery('#resultLoading .bg').height('100%');
    jQuery('#resultLoading').fadeIn(300);
	jQuery('body').css('cursor', 'wait');
}
	
//ajaxindicatorstart
function ajaxindicatorstop(){
	jQuery('#resultLoading .bg').height('100%');
    jQuery('#resultLoading').fadeOut(300);
	jQuery('body').css('cursor', 'default');
}


	
//edit_payment_section
function edit_payment_section(payment_id){				
	$('.right_panel h1.panel_title').text('Edit Expense');
	$('#undeposit_section_payment').hide();
	$('#payment_data_form_container').show();
	showRightSlide();
	$.ajax({
		type: "post",
		url:jobCapperBaseUrl+"payments/payment_info",
		data: {payment_id : payment_id},	
		dataType: "json",
		error: function() {
		  window.top.location.href=jobCapperBaseUrl+"login";
		  return false;
	   },
		success: function(resp){
		
			if(resp=='' || resp==null){
				window.top.location.href=jobCapperBaseUrl+"login";
				return false;
			}
			$('.right_panel h1.panel_title').text('Add Expense');
			$('.right_panel h1.panel_title').removeClass('add_income');
			$("#laborpayment_ajax tbody").html('');
			$.each(resp[0].splitpaymentlist, function(i, item) {
				var $tr = $('<tr>').append(
					$('<td>').text(item.Date),
					$('<td>').text(item.CheckNum),
					$('<td>').text(item.Ename),
					$('<td>').text(item.Note),
					$('<td>').text(item.Amount)
					
				).appendTo('#laborpayment_ajax');
				//console.log($tr.wrap('<p>').html());
			});
			
			
			
			$.each(resp, function (i, item) {
				$('#payment_category option').show();
				$('#payment_category option.payment_Income').hide();
				AccountPaymentTypeSelectionExpense('1');
				$("#account_payment_id").val(item.Credit);
				$("#payment_category").val(item.Debit).trigger("chosen:updated");
				$('#payment_data_form').find('.slider_content_refund').show();
				$('#payment_data_form').find('#payment_type').attr("onchange","change_payment_type(this.value)");
				
				if(GLOBALACCOUNTID==resp[0].Debit){
					$('.right_panel h1.panel_title').text('Add Income');
					$('.right_panel h1.panel_title').addClass('add_income');
					$('#payment_category option').hide();
					$('#payment_category option.payment_Income').show();
					AccountPaymentTypeSelectionClient();
					$("#account_payment_id").val(item.Debit);
					$("#payment_category").val(item.Credit).trigger("chosen:updated");
					$('#payment_data_form').find('.slider_content_refund').hide();
					$('#payment_data_form').find('#payment_type').attr("onchange","change_payment_type(this.value,'client')");
				}
				
				$("#entity_name").attr('disabled',false);
				$("#payment_category").attr('disabled',false);
				
				$("#payment_id").val(payment_id);
				$("#jobbase_entity_id").val(item.JobBaseEntityID);
				$("#myModalLabel").html("Edit Transaction");	
				
				if(item.PeopleName!="" && item.PeopleName!=null){
					$("#entity_name").val(item.PeopleName);
				}else if(item.VendorName!="" && item.VendorName!=null){
					$("#entity_name").val(item.VendorName);
				}else if(item.ClientName!="" && item.ClientName!=null){
					$("#entity_name").val(item.ClientName);
				}else if(item.miscellaneousName!="" && item.miscellaneousName!=null){
					$("#entity_name").val(item.miscellaneousName);
				}else if(item.EntityID == PAYMENT_ENTITY_ID_ACCOUNT){
					$("#entity_name").val('Initial Balance');
					$("#entity_name").attr('disabled',true);
					$("#payment_category").val(PAYMENT_CATEGORY_ACCOUNT_RECEIVABLE_ID);
					$("#payment_category").attr('disabled',true);
				}else {
					$("#entity_name").val(item.miscellaneousName);
				}	
				$("#entity_id").val(item.EntityID);
				$("#paymentMiscellaneousID").val(item.paymentMiscellaneousID);
				$("#payment_date_edit").val(item.Date);
				var paymentEditDate=item.Date.split('/');
				paymentEditDates=paymentEditDate[0]+','+paymentEditDate[1]+','+paymentEditDate[2];
				
				$("#payment_date_edit").datepicker('setDate', new Date(paymentEditDates));
				if(item.Amount < 0) {
					$("input[name=return_amount]").prop ( "checked" ,"checked" );
				}
				var Amount = parseFloat(item.Amount).toFixed(2);
				Amount = Math.abs(Amount);
				Amount = parseFloat(Amount).toFixed(2);
				//alert(Amount.toString().indexOf('.'));
				if(Amount.toString().indexOf('.')==-1){
					Amount=Amount+'.00';
				}
				$("#amount").val('$'+Amount);
				$("#payment_type").val(item.PaymentTypeID);
				$("#check").val(item.CheckNum);
				if($("#payment_type").val() == '1'){
					$('#payment_check_option').show();
				}else {
					$('#payment_check_option').hide();
				}									
				$("#Check").val(item.CheckNum);
				$("#direction").val(item.Direction);
				$("#direction").attr('disabled',true);
				$("#note").val(item.Note);
				$("#actionType").val("edit");
			});	
			$('#payment_data_form').show();
			$('#loading-jobcapper-slide').fadeOut(1000);
		}	
	});
}
var GLOBALAMOUNTPAYOUT=$('#payout_total_amount').text().replace("$","");

//payment_payout_amount change function
$(document).on("change","div#payment_payout_amount input#amount",function(){
	$('#payoutAmountWarning').text(' ');
	if(($(this).val().replace("$","")>=0) && ($(this).val().replace("$","")<=parseFloat(totalPayoutAmountSubmission))){
		$('#payout_total_amount').text($(this).val());
	}else{
		$('#payout_total_amount').text(totalPayoutAmountSubmission);
		$('#payoutAmountWarning').css('color','red');
		$('#payoutAmountWarning').text('Amount should not exceed than pay balance');
	}
});



//transfer funds to and from option change
$(document).on("change","#from_account,#to_account",function(){
	//$("[class^=jobCapperAccountType]").show();
	switch($(this).attr('id')){
		case 'from_account':
			$('#to_account').find('.'+$(this).attr('class')).hide();
		case 'to_account':
			$('#from_account').find('.'+$(this).attr('class')).hide();
		break;
	}
});

//make payout submission on db 
function makePayoutSubmission(){
	var formData = new FormData();
	formData.append('debit',$('#payout_account_first').val());
	if(OTHERAMOUNTSELECT==1){
		formData.append('amount',$('form#payment_data_form_payout input#amount').val().replace("$",""));
	}else{
		formData.append('amount',$('#payout_total_amount').text().replace("$",""));
	}
	formData.append('credit',$('#payout_account_id').val());
	if($('#payout_total_amount').text().replace("$","")!='0.00'){
		$('#payout_recipient_error').text('');
		//ajax
		$.ajax({
			type:'post',
			url:jobCapperBaseUrl+'payments/payoutPaymentSubmission',
			data:formData,
			processData: false,
			contentType: false,
			datatype:'text/html',
			success:function(response){
				//window.location.href=jobCapperBaseUrl+"payments?AccountID="+GLOBALACCOUNTID;
				hideRightSlide();
				getAccountPayments();
			}
		});
	}else{
		$('#payout_recipient_error').text('Amount should greater than 0.00');
		return false;
	}
}

//payout slide first dropdown
$(document).on("change","#payout_account_first",function(){
	var current=$(this).find(":selected").text();
	var current=current.split("(");
	var payBalancePrice=(current[1].replace(')','')!='0.00')?current[1].replace(')',''):'0.00';
	
	$('#payout_total_amount').text(payBalancePrice);
});

//PaymentAccountType-for showing type of account payment index
function PaymentAccountType(){
	if(GLOBALACCOUNTID){
		$('#jobCapperPaymentPayout').hide();
		$('#jobCapperPaymentDeposit').hide();
		$.ajax({
			url:jobCapperBaseUrl+'payments/getAccountType/'+GLOBALACCOUNTID,
			datatype:'text/html',
			success:function(response){
				if(response){
					$('.accountOptionID'+response).parents('li').show();
					$(".accountTypeSelection option:contains(" + response + ")").attr('selected', 'selected');
					switch(response){
						case 'Asset':
						$('#jobCapperPaymentDeposit').show();
						break;
						case 'Liability':
						$('#jobCapperPaymentPayout').show();
						break;
						default:
						$('#jobCapperPaymentPayout').hide();
						$('#jobCapperPaymentDeposit').hide();
						break;
					}
				}
			}
		});
	}	
}

//payment index type dropdown
function PaymentAccountTypeChange(th){
	$('#jobCapperPaymentPayout').hide();
	$('#jobCapperPaymentDeposit').hide();
	if($(th).text()){
		$('.accountOptionID').parents('li').hide();
		$('.accountOptionID'+$(th).find(':selected').text()).parents('li').show();
		switch($(th).find(':selected').text()){
			case 'Asset':
			$('#jobCapperPaymentDeposit').show();
			$('#jobCapperPaymentIncome').show();
			break;
			case 'Liability':
			$('#jobCapperPaymentPayout').show();
			$('#jobCapperPaymentIncome').hide();
			break;
			default:
			$('#jobCapperPaymentPayout').hide();
			$('#jobCapperPaymentIncome').hide();
			$('#jobCapperPaymentDeposit').hide();
			break;
		}
		
	}
}



