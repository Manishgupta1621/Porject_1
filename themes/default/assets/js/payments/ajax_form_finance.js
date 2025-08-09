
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
				pastDepositListing();
				resetUndeposit();
			}
		}
	});
	}
}

$(document).ready(function (){
getAccountPayments(selectedid);//call internal method

//SearchFormShow
	$( "#SearchFormShow, .shprc" ).click(function() {
		$( "#SearchFormArea" ).slideToggle( "slow" );	
		$( ".advance-search" ).slideToggle("slow" );			
	});
	
	if(showSearch==1){
		$( "#SearchFormArea" ).show();
		$( ".advance-search" ).hide();
	}else{
		$( "#SearchFormArea" ).hide(); 
	}
	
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
	
});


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
	
	





	
 //deletePayment
function deletePayment(url='',id, amt, type ) {	

	
		$('#delContentDiv').empty();
		$('#delContentModal').modal('hide');
		/*$.ajax({
			type:'get',
			url:'<?php echo base_url()?>jobs/getPaymentNote/'+id,
			datatype:'text/html',
			success:function(response){
				$('#notesContentDiv').html(response);
				$('#notesContentModal').modal('show');
			}
		});*/
		
		if(IsSubscriptionOver == 'yes') {
			$('#subscriptionOverMessage').modal('show');       
			return false;
		}
		
		var message = "Are you sure you want to delete this payment?";
			
		if(type!=''){
		
			$.ajax({
				type:'get',
				url:jobCapperBaseUrl+'jobs/split_dep_payment_finance/'+id+'/'+type,
				
				//datatype:'text/html',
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

 //deletePayment
function AuthenticatePayment(url='') {
	if (confirm("Are you sure you want to Authenticate this payment?")) {
		
		
		
		$.ajax({
			url:url,
			datatype:'text/html',
			success:function(response){
				if(response=='changed'){
					getAccountPayments();
				}else{
				alert(response);
				}
			}
		});
		return false;
	}
	return false;
}


//trasfer_fund
function trasfer_fund(){   
	$('#ajax_account_form').modal('show');		
}

//paymentAction
/* function paymentAction(targetID,pageaction,objectID,typeVal){
	$('#ajax_payment_form').modal('show');
	$('#ajaxpageFrom').val(targetID);
} */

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
		indtata += ' <td><a href="javascript:void(0)" onclick="return AuthenticatePayment(\''+jobCapperBaseUrl+'payments/authpayment?payid='+tdata.PaymentID+'&action=open\')" class="authAction btn GreenAuthBtn smallbtn btn-action" title="Authenticate">Authenticated</a> </td>';
		}else{
		indtata += ' <td><a href="javascript:void(0)" onclick="return AuthenticatePayment(\''+jobCapperBaseUrl+'payments/authpayment?payid='+tdata.PaymentID+'&action=close\')" class="authAction btn yellowbtn smallbtn btn-action" title="Unauthenticate">&nbsp;Authenticate&nbsp; </a> </td>';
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


$.urlParam = function(name){
    var results = new RegExp('[\?&]' + name + '=([^&#]*)').exec(window.location.href);
    if (results==null){
       return '';
    }
    else{
       return results[1] || '';
    }
}


var datatable_start = '';
var datatable_length = '';


$('#table_instance').bind('page', function () {
    //call some function here
});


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
				});								/*					@Developer: Ahan					@Method: from ajax_form_finance.js					@Params: 					@Creation Date: 11/1/2018					@Description: Starting Balance needs to be identified in each account.(Highlight and or name Starting Balance)				*/
				var page_info = dt.page.info();								var first_row_date = $('div#vendorpagetop_wrapper table#vendorpagetop tbody tr:first td:nth-child(2)').text();				var last_row_date = $('div#vendorpagetop_wrapper table#vendorpagetop tbody tr:last td:nth-child(2)').text();								var first_row_time = new Date(first_row_date).getTime();				var last_row_time = new Date(last_row_date).getTime();									if(page_info.page == 0 && first_row_time < last_row_time){					$('div#vendorpagetop_wrapper table#vendorpagetop tbody tr:first td').css('background-color', 'yellow');				} else if(page_info.page == page_info.pages-1 && first_row_time > last_row_time){					$('div#vendorpagetop_wrapper table#vendorpagetop tbody tr:last td').css('background-color', 'yellow');				}				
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
PaymentAccountTypeChange('new');
//payment index type dropdown
function PaymentAccountTypeChange(th){

	//$('.accountslist').hide();
 $('#jobCapperPaymentPayout').hide();
	$('#jobCapperPaymentDeposit').hide(); 
	
	//alert($('.accountOptionID'+$("#AccountTypeID").find(':selected').text()).length);
		$('.accountOptionID').parents('li').hide();
		
		$('.accountOptionID'+$("#AccountTypeID").find(':selected').text()).parents('li').show();
		if($("#AccountTypeID").find(':selected').text()=='Liability'){
		$('.payabletext').show(); 
		}else{
		$('.payabletext').hide(); 
		}
		/* switch($("#AccountTypeID").find(':selected').text()){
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
			
		} */
	
}


