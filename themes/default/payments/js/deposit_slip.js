var pastDeposits;
var pendingDeposits;
var editpaymentForNo = 'no';
/* $(document).ready(function(){
display_no_option();

}); */


//getDepositLeft left section of deposit slip
function getDepositLeft(th,paymentId,type=''){
	if(paymentId){
		if(type!='child'){
			var payment_date_edit_deposit=$('#payment_date_edit_deposit').val();
			var deposit_account_id=$('#deposit_account_id').val();
			($('#payment_date_edit_deposit').val()=='')?$('#payment_date_edit_deposit').val(''):payment_date_edit_deposit;
			(deposit_account_id=='')?$('#deposit_account_id').val(' '):deposit_account_id;
			$('#payment_date_edit_deposit').removeClass('depositSlipDate');
			$('#deposit_account_id').removeClass('depositSlipDebit');
			
		}
		$.ajax({
			type:'post',
			url:jobCapperBaseUrl+"payments/payment_info",
			data:{payment_id:paymentId,type:'depositSlip'},
			success:function(data){
				var jsonPayment=$.parseJSON(data);
				$.each(jsonPayment[0],function(index,value){
					if(value==null){ value=''; }
					if($('.depositSlip'+index).hasClass('depositSlipText')){
						$('.depositSlip'+index).text(value);
					}else{
						
						if(index=='Date'){
							var paymentEditDate=value.split('/');	
							paymentEditDates=paymentEditDate[1]+','+paymentEditDate[0]+','+paymentEditDate[2];
							$('.depositSlip'+index).datepicker('setDate', new Date(paymentEditDates));
							$('.only_line.fill_input.depositSlipDate').val(value);
							$('#payment_date_edit_deposit').val(value);
						}else{
							$('.depositSlip'+index).val(value);
						}
					}
				}); 
			}
		});
	}
}

//getDepositRight for right section
function getDepositRight(th,paymentId){
	pastDepositListing();
		resetUndeposit();
		$.ajax({
			type:'post',
			url:jobCapperBaseUrl+"payments/depositPaymentsChild",
			data:{payment_id:paymentId,type:'depositChildPayments'},
			success:function(data){
				if(data!=''){
					$('.deposit_slip_right').html(data);
					$('#depositSlipLocation').val($('.toggleCompanyLocation').text());
					$(".curMask").maskMoney({thousands:'', decimal:'.', allowZero:true, prefix: ' $'});
				}
			},
			complete:function(response){
				getDepositLeft('.deposit_slip_right_row:nth-child(2)',paymentId,'child');
			}
		});
	
}

function getLeftChildPayments(th,paymentId){
	//if(typeof pendingDeposits!='undefined' && pendingDeposits.length>0){
		$("html, body").animate({ scrollTop: 0 }, "slow");
		$('#payment_date_edit_deposit').addClass('depositSlipDate');
		$('#deposit_account_id').addClass('depositSlipDebit');
		
		getDepositLeft(th,paymentId,'child');
		getDepositRight(th,paymentId);
		editpaymentForNo = 'yes';
		display_no_option();
	/* }else{
		setTimeout(function(){
			getLeftChildPayments(th,paymentId);
		},500);
	} */
}
	
//make undeposit submission on db

function makeUndepositSubmission(){
	$('.depositSlipError').empty();
	var formvalid = 1;
	
	if(!$('#deposit_account_id').parsley().isValid()){
	$('#deposit_account_id').addClass('parsley-error');
	//$('.depositSlipError').text('Please Select Date for deposit');
	formvalid = 0;
	
	}else{
	$('#deposit_account_id').removeClass('parsley-error');
	}

		
	var depositSlipLessCash=$('#depositSlipLessCash').val().replace(/[^0-9.\s]/gi,"");
	var depositSlipCash=$('#depositSlipCash').val().replace(/[^0-9.\s]/gi,"");
	if(parseFloat(depositSlipCash)<parseFloat(depositSlipLessCash)){
		//$('#depositSlipLessCash').val('$0.00');
		alert("Less Cash cannot greater than Cash Amount");
		//return accounting.formatMoney(subTotal);
		return false;
	}
	
	
	if(formvalid==1){
	
    if($('#payment_date_edit_deposit').parsley().isValid()){
		var formData = new FormData();
		formData.append('account_id',$('#deposit_account_id').val());
		formData.append('amount',$('#undeposit_total_amount').text().replace("$",""));
		formData.append('payment_date_edit',$('#payment_date_edit_deposit').val());
		formData.append('paymentSubmitType','Deposit');
		formData.append('mainAccountId',AccountID);
		formData.append('depositSlipCash',$('#depositSlipCash').val());
		formData.append('depositSlipLessCash',$('#depositSlipLessCash').val());
		
		formData.append('deposit_account_id',$('#deposit_account_id').val());
		
		
		//deposit payment id set section
		var makeDepositIdArray=[];
		$('.deposit_slip_right_checks').each(function(){
			var currentPaymentid=$(this).attr('data-paymentid');
			makeDepositIdArray.push(currentPaymentid);
		});
		formData.append('hiddenPaymentIds',makeDepositIdArray);
		
		var cashDepositAmount=$('#depositSlipCash').val().replace(/[^0-9.\s]/gi,"");
			if($('.deposit_slip_right_checks').length != 0 || cashDepositAmount>0){
				$.ajax({
					type:'post',
					url:jobCapperBaseUrl+'payments/undepositPaymentSubmission',
					data:formData,
					processData: false,
					contentType: false,
					datatype:'text/html',
					success:function(response){
						pastDepositListing();
						resetUndeposit();
						getUndepositedRecords();
						$('.depositSlipSucess').text('Payment deposited successfully');
						$('.depositSlipSucess').fadeOut(5000).delay(2000);
					}
				});
			}
		}else{
			$('.depositSlipError').text('Please Select Date for deposit');
			return false;
		}
	
	}
}


//make deposit edit
function makeDepositEdit(id){
	
	var depositSlipLessCash=$('#depositSlipLessCash').val().replace(/[^0-9.\s]/gi,"");
	var depositSlipCash=$('#depositSlipCash').val().replace(/[^0-9.\s]/gi,"");
	if(parseFloat(depositSlipCash)<parseFloat(depositSlipLessCash)){
		//$('#depositSlipLessCash').val('$0.00');
		alert("Less Cash cannot greater than Cash Amount");
		//return accounting.formatMoney(subTotal);
		return false;
	}
	
	
						
    if($('#payment_date_edit_deposit').parsley().isValid()){
		var formData = new FormData();
		formData.append('account_id',$('#deposit_account_id').val());
		formData.append('amount',$('#undeposit_total_amount').text().replace(/[^0-9.\s]/gi,""));
		formData.append('payment_date_edit',$('#payment_date_edit_deposit').val());
		formData.append('paymentSubmitType','Deposit');
		formData.append('mainAccountId',AccountID);
		if(typeof $('#depositSlipCash').val()!='undefined'){
			formData.append('depositSlipCash',$('#depositSlipCash').val());
			formData.append('depositCashId',$('#hiddendepositSlipCash').val());
		}
		if(typeof $('#depositSlipCash').val()!='undefined'){
			formData.append('depositSlipLessCash',$('#depositSlipLessCash').val());
			formData.append('LessCashId',$('#hiddendepositSlipLessCash').val());
		}
		formData.append('hiddenPaymentIds',$('#hiddenPaymentIds').val());
		
		var newPaymentId=[];
		$('.deposit_slip_right_row_cell div.circle_icons a.red_ico').each(function(){
			newPaymentId.push($(this).attr('onclick').replace(/[^0-9\s]/gi,""));
			
		});
		formData.append('newPaymentIds',newPaymentId);
		
		formData.append('id',id);
		if($('.deposit_slip_right_checks').length != 0){
			$.ajax({
				type:'post',
				url:jobCapperBaseUrl+'payments/depositPaymentEdit',
				data:formData,
				processData: false,
				contentType: false,
				datatype:'text/html',
				success:function(response){
					if($.trim(response)=='success'){

						getUndepositedRecords();
						pastDepositListing();
						resetUndeposit();
						
						$.ajax({
						type:'post',
						url:jobCapperBaseUrl+'payments/getUndepositedRecords',
						data:{undeposit_payment:1,AccountID:$("#globalAccountId").val()},
						datatype:'text/html',
						success:function(response){
								if($.trim(response)!=''){
									pendingDeposits=$.parseJSON(response);
									var pendingDepositHtml=pendingPaymentsIteration();
									$('#jobCapPendingDeposit').html(pendingDepositHtml);
								}else{
								$('#jobCapPendingDeposit').html('');
								}
							}
						});
						
						
						$('.depositSlipSucess').text('Payment Edited successfully');
						$('.depositSlipSucess').fadeOut(5000).delay(2000);
					}else{
					alert($.trim(response));
					}
				}
			});
		}
	}else{
		alert('Please Select Date');
        return false;
	}
}

//pastDepositListing
function pastDepositListing(){
	$('#pastDepositListing').hide();
	$.ajax({
		url:jobCapperBaseUrl+'payments/pastDepositListing',
		datatype:'json',
		success:function(response){
			if($.trim(response)!=''){
				pastDeposits=$.parseJSON(response);
				var pastDepositHtml='';
				if(pastDeposits){
				$.each(pastDeposits,function(index,deposits){
					pastDepositHtml+=getPastDepositHtml(pastDeposits[index]);
				});
				}
				$('#pastDepositListing').empty();
				if($('#pastDepositListing').is(':empty')){
					$('#pastDepositListing').html(pastDepositHtml).show();
				}
				display_no_option();
			}
		}
	});
}

/*
getPastDepositHtml
This method is for generating new past deposit html with data
*/
function getPastDepositHtml(singleDeposit){
	var paymentID=singleDeposit.PaymentID;
	//td each without action
	$("#hiddenpastDeposit tr td:not(.action)").each(function(){
		var tdId=$(this).attr('id');
		var trId="pd-"+paymentID;
		$(this).parent('tr').attr('id',trId);
		switch(tdId){
			case 'pastDepositDate':
			$(this).html(singleDeposit.Date);
			break;
			case 'pastDepositedPayee':
			$(this).html('Deposited');
			break;
			case 'pastDepositedAmount':
			$(this).html(accounting.formatMoney(singleDeposit.Amount));
			break;
		}
	});
	
	//td each withaction
	$("#hiddenpastDeposit tr td#pastDepositedAction a").each(function(){
		viewLink=jobCapperBaseUrl+'view-job/'+singleDeposit.JobBaseID;
		switch($(this).attr('title')){
			case 'Edit Payment':
			$(this).attr('href','javascript:void(0)');
			$(this).removeAttr('onclick');
			if(editPaymentPrivaledges){
				$(this).attr("onclick","getLeftChildPayments(this,'"+paymentID+"')");
				$(this).attr("data-id",paymentID);
			}
			break;
			case 'Delete':
			$(this).attr('href','javascript:void(0)');
			$(this).removeAttr('onclick');
			if(deletePaymentPrivaledges){ $(this).attr("onclick","deleteDepositedPayment(this,'"+paymentID+"')"); }
			break;
		}
	});
	return $("#hiddenpastDeposit tbody").html();
}
	
//delete temporary current payment and effect the total
var deletedPaymentsId=[];
function deletedUndepositPayment(th,paymentId){
	//moved payment id on hidden
	deletedPaymentsId.push(paymentId);
	$('#hiddenPaymentIds').val(deletedPaymentsId.toString());
	
	var currentjobaseid=$(th).parents("tr").attr('data-job_bsid');
	//clone html and hide actions
	var currentParent=$(th).parents('.deposit_slip_right_row');
	
	var currentHtml=currentParent.find('.circle_icons').end().clone();
	var clientName=$(currentHtml).find('.deposit_slip_right_row_cell:first').text();
	var amount=$(currentHtml).find('.deposit_slip_right_row_cell:last').text();
	var id=$(currentHtml).find('#hiddenActionId').val();
	var jobNumber=$(currentHtml).find('#hiddenJobNumber').val();
	var jobDate=$(currentHtml).find('#hiddenJobDate').val();
	currentHtml=generateDepositTable(clientName,amount,id,jobNumber,jobDate,currentjobaseid);
	
	$('#jobCapPendingDeposit').append(currentHtml);
	$('.moveAllPaymentsDeposit').show();
	
	//total and subtotal based on current amount
	currentParent.remove();
	var subTotal=CalculateSubTotal().replace(/[^0-9.\s]/gi,"");
	var total=calculateTotal(subTotal);
	$("#undeposit_total_amount").text(total);
	$("#depositSlipSubTotal").text(accounting.formatMoney(subTotal));
	
	if($('.deposit_slip_right').find('.circle_icons').length==0){
		$('.deposit_slip_right .deposit_slip_right_row:last').next().find('a:first');
	}
	editpaymentForNo = 'no';
	display_no_option();
	
}

function display_no_option(){


	/* if(editpaymentForNo != 'yes'){//alert($("#deposit-slip-inner-content .green_ico").length);
	//alert($("#deposit-slip-inner-content .green_ico").length);
		//if($("#deposit-slip-inner-content .green_ico").length > 0){
		if($(".deposit_slip_content .green_ico").length > 0){
			$('.withoutclientpayment').hide();
			$('.withclientpayment').show();
			$('.withoutclientpayment').removeAttr('selected');
			//$('.withclientselectoption').attr('selected', 'selected');
			//alert($("#deposit_account_id option:eq(2)").val());
			$("#deposit_account_id option:eq(1)").attr("selected", "selected");
			$("#deposit_account_id").val("");
			//$('#deposit_account_id').find('option[text="Select Account"]').val();
		}else{
			$('.withoutclientpayment').show();
			$('.withclientpayment').hide();
			$('.withclientselectoption').removeAttr('selected');
			//$('.withoutclientpayment').attr('selected', 'selected');
			$("#deposit_account_id option:eq(0)").attr("selected", "selected");
			$("#deposit_account_id").val("no account");
		}
	} */

}

//move selected payments to deposit
function moveSelectedPaymentsDeposit(){

	if($('.jobCapperPendingCheckBox:checked').length>0){
		$('.jobCapperPendingCheckBox:checked').each(function(){
			addPaymentToDeposit(this);
			
		});
	}
	editpaymentForNo = 'no';
	display_no_option();
	
	
	$("html, body").animate({ scrollTop: 0 }, "slow");
}



//generate table data from div
function generateDepositTable(clientName,amount,id,jobNumber,jobDate,currentjobaseid){
	//var viewHtml='<a onclick="getDepositLeft(this,'+id+')" href="javascript:void(0);" title="" class="table_ico fa fa-search green_ico"></a>';
	viewHtml='<a  href="'+JOBVIEWLINK+'/'+currentjobaseid+'" title="" class="table_ico fa fa-search green_ico"></a>';
	var deleteHtml='<a onclick="deletedUndepositPayment(this,'+id+')" href="javascript:void(0);" title="" class="table_ico fa fa-close red_ico"></a>';
	return '<tr><td><input id= "'+id+'" type="checkbox" class="jobCapperPendingCheckBox" /></td><td id="depositTableClientName">'+clientName+'</td><td id="depositTableAmount">'+amount+'</td><td id="depositTableJobNumber">'+jobNumber+'</td><td id="depositTableDate">'+jobDate+'</td><td id="depositTableActions" style="display:none;" class="jobCapperActionId_'+id+'">'+viewHtml+deleteHtml+'</td></tr>';
}

//generate deposit div form table data
function generateDepositDiv(clientName,amount,id,jobNumber,jobDate,currentjobaseid){
	//var viewHtml='<a onclick="getDepositLeft(this,'+id+')" href="javascript:void(0);" title="" class="table_ico fa fa-search green_ico"></a>';
	viewHtml='<a  href="'+JOBVIEWLINK+'/'+currentjobaseid+'" title="" class="table_ico fa fa-search green_ico"></a>';
	
	var deleteHtml='<a onclick="deletedUndepositPayment(this,'+id+')" href="javascript:void(0);" title="" class="table_ico fa fa-close red_ico"></a>';
	return '<div class="deposit_slip_right_row deposit_slip_right_checks" data-paymentID="'+id+'"><div class="deposit_slip_right_row_cell col-xs-40">'+clientName+'</div><div class="deposit_slip_right_row_cell col-xs-60 undeposit_checks_amount">'+amount+'<div class="circle_icons">'+viewHtml+deleteHtml+'<input type="hidden" id="hiddenJobNumber" value="'+jobNumber+'"/><input type="hidden" id="hiddenJobDate" value="'+jobDate+'"/><input type="hidden" id="hiddenActionId" value="'+id+'"/></div>';
}

//add payment to deposit screen
function addPaymentToDeposit(th){
	$(th).prop('checked',false);
	var currentParent=$(th).parents('tr');
	currentParent.remove();
	/*hidden payments id section*/
	var hidden=$('#hiddenPaymentIds').val();
	var hidden=hidden.split(",");
	var currentPaymentId=$(th).parents("tr").attr('id').split("-")[1];
	var currentjobaseid=$(th).parents("tr").attr('data-job_bsid');
	var currentPaymentIndex=hidden.indexOf(currentPaymentId);
	if (currentPaymentIndex > -1) {
		hidden.splice(currentPaymentIndex, 1);
	}
	$('#hiddenPaymentIds').val(hidden);

	//chaining
	var currentHtml=currentParent.clone();
	var clientName=$(currentHtml).find('#depositTableClientName').text();
	var amount=$(currentHtml).find('#depositTableAmount').text();
	var actions=$(currentHtml).find('#depositTableActions').html();
	//var id=$(currentHtml).find('#depositTableActions').attr('class').split("_")[1];
	var id=currentPaymentId;
	//var jobNumber=$(currentHtml).find('#depositTableJobNumber').html();
	var jobNumber=$(currentHtml).find('#depositTableJobNumber').find('a').html();
	
	//console.dir( $(currentHtml).find('#depositTableJobNumber').find('a').html() );
	
	var jobDate=$(currentHtml).find('#depositTableDate').html();
	currentHtml=generateDepositDiv(clientName,amount,id,jobNumber,jobDate,currentjobaseid);
	$(".deposit_slip .deposit_slip_content .deposit_slip_right").find('#hiddenPaymentIds').before(currentHtml);
	
	//total and subtotal based on current amount
	var subTotal=CalculateSubTotal().replace(/[^0-9.\s]/gi,"");
	var total=calculateTotal(subTotal);
	$("#undeposit_total_amount").text(total);
	$("#depositSlipSubTotal").text(accounting.formatMoney(subTotal));
	
	//add all button hide section
	if($('.jobCapperPendingCheckBox').length==0){
		$('.moveAllPaymentsDeposit');
	}
	
}

//move all payments to deposit screen
function moveAllPaymentsDeposit(){
	$('#jobCapPendingDeposit .jobCapperPendingCheckBox').each(function(){
		addPaymentToDeposit(this);
	});
	$("html, body").animate({ scrollTop: 0 }, "slow");
	return false;
	$('.moveAllPaymentsDeposit');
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
				pastDepositListing();
				resetUndeposit();
			}
		}
	});
	}
}

//reset Button
function resetUndeposit(){	
	$('.deposit_reset_val').val(' ');
	$('.depositSlipText').text(' ');
	/* $('.deposit_slip_right div.circle_icons a.red_ico').each(function(){
		$(this).parents('.deposit_slip_right_row').remove();
	}); */
	$('.deposit_slip_right_checks').remove();

	var pendingDepositHtml=pendingPaymentsIteration();
	$('#jobCapPendingDeposit').html(pendingDepositHtml);
	
	$('#depositSlipSubTotal').text('$0.00');
	$('#depositSlipCash').val('$0.00');
	$('#depositSlipLessCash').val('$0.00');
	$('#undeposit_total_amount').text('$0.00');
	$('.deposit_slip_right a.btn-action:first').text('Make Deposit');
	$('.deposit_slip_right a.btn-action:last').text('Reset');
	editpaymentForNo = 'no';
	display_no_option();
		
}
	
//CASH keyup
$(document).on("keyup","#depositSlipCash",function(){
	var oneMillion='1000000000.00';
	var current=$(this).val().replace(/[^0-9.\s]/gi,"");
	var undepositCheckTotal=undepositChecksTotal();
	/*check if length more than million*/
	if(current.length>oneMillion.length){
		$(this).css('border','1px solid #B51900');
		$(this).val(accounting.formatMoney(CASHBEFOREKEY));
		return false;
	}else{
		$(this).css('border','none');
	}
	/*check if length more than million*/
	
	var depositCash='';
	if(current.indexOf("$")>=0){
		if(ONREADYCASH==$.trim(current)){
			return false;
		}
		depositCash=current.replace(/[^0-9.\s]/gi,"");
	}
	
	if(depositCash!='0.00'){
		var diff=parseFloat(depositCash)-parseFloat(CASHBEFOREKEY);
		var subTotal=CalculateSubTotal().replace(/[^0-9.\s]/gi,"");
		var total=calculateTotal(subTotal);
		$("#undeposit_total_amount").text(total);
		$("#depositSlipSubTotal").text(accounting.formatMoney(subTotal));
	}else{
		$("#undeposit_total_amount").text(undepositCheckTotal);
		$("#depositSlipSubTotal").text(accounting.formatMoney(subTotal));
	}
});
	
//LESS CASH keyup
var lastLessCashValue='';
$(document).on("keyup","#depositSlipLessCash",function(){


	var subTotal=CalculateSubTotal().replace(/[^0-9.\s]/gi,"");
	var depositCash='';
	if($(this).val().indexOf("$")>=0){
		if(ONREADYLESSCASH==$.trim($(this).val().replace(/[^0-9.\s]/gi,""))){
				return false;
		}
		depositCash=$(this).val().replace(/[^0-9.\s]/gi,"");
	}
	
	if(parseFloat(depositCash)>parseFloat(subTotal)){
		//alert('Amount should less than subtotal');
		$(this).css('border','1px solid #B51900');
		/* if(lastLessCashValue==''){ lastLessCashValue= LESSCASHBEFOREKEY;}
		$(this).val(accounting.formatMoney(lastLessCashValue));
		return false; */
	}else{
		$(this).css('border','none');
		lastLessCashValue='';
	}	
	if(depositCash!='0.00'){
		var total=calculateTotal(subTotal);
			$("#undeposit_total_amount").text(total);
		}else{
			$("#undeposit_total_amount").text(accounting.formatMoney(subTotal));
		}
});

$(document).on("focus","#depositSlipCash",function(){
	ONREADYCASH=$(this).val().replace(/[^0-9.\s]/gi,"");
	
});
$(document).on("focus","#depositSlipLessCash",function(){
	ONREADYLESSCASH=$(this).val().replace(/[^0-9.\s]/gi,"");
});

$(document).on("keydown","#depositSlipLessCash",function(){
	LESSCASHBEFOREKEY=$(this).val().replace(/[^0-9.\s]/gi,"");
});

$(document).on("keydown","#depositSlipCash",function(){
	CASHBEFOREKEY=$(this).val().replace(/[^0-9.\s]/gi,"");
});

//calculateTotal
function calculateTotal(subTotal){
	var depositSlipLessCash=$('#depositSlipLessCash').val().replace(/[^0-9.\s]/gi,"");
	var finalTotal=parseFloat(subTotal)-parseFloat(depositSlipLessCash);
	if(parseFloat(subTotal)<parseFloat(depositSlipLessCash)){
		//$('#depositSlipLessCash').val('$0.00');
		return accounting.formatMoney(subTotal);
		
	}else{
		return accounting.formatMoney(finalTotal);
	}
	
}

//CalculateSubTotal
function CalculateSubTotal(){
	var undepositChecksAmount=undepositChecksTotal().replace(/[^0-9.\s]/gi,"");
	var depositCashAmount=$('#depositSlipCash').val().replace(/[^0-9.\s]/gi,"");
	var finalSubTotal=parseFloat(undepositChecksAmount)+parseFloat(depositCashAmount);
	return accounting.formatMoney(finalSubTotal);
}

//undeposit checks total
function undepositChecksTotal(){
	var total=0;
	$(".deposit_slip_right_row_cell.col-xs-60.undeposit_checks_amount").each(function(){
		currentAmount=$(this).text().replace(/[^0-9.\s]/gi,"");
		total+=parseFloat(currentAmount);
	});
	return accounting.formatMoney(total);
}

//ready
$(function(){
    getUndepositedRecords();
	
	
	$('#depositSlipLocation').val($('.toggleCompanyLocation').text());
   	$(".curMask").maskMoney({thousands:'', decimal:'.', allowZero:true, prefix: ' $'});
	DEPOSITSUBTOTAL=$('#depositSlipSubTotal').text().replace(/[^0-9.,\s]/gi,'');
	DEPOSITTOTAL=$('#undeposit_total_amount').text().replace(/[^0-9.,\s]/gi,'');
	ONREADYCASH=$('#depositSlipCash').val().replace(/[^0-9.,\s]/gi,'');
	ONREADYLESSCASH=$('#depositSlipLessCash').val().replace(/[^0-9.,\s]/gi,'');
	
	//set default date to today
	$('#payment_date_edit_deposit').datepicker().datepicker("setDate", new Date());
	
	
	if(ISDEPOSITED=='1' && DPAYMENTID!='' && DDELETED==''){
		getLeftChildPayments('',DPAYMENTID);
	}
	else if(DPAYMENTID!='' && DDELETED!=''){
		deleteDepositedPayment('',DPAYMENTID);
	}else{
		setTimeout(function(){
			moveAllPaymentsDeposit();
		},2000);
	}
	setTimeout(function(){
		pastDepositListing();
	},3000);
	$('#depositSlipSubTotal').val('$0.00');
});

//this is used for checking all 
$(document).on("click","#checkAllUndeposit",function(){
	if($(this).is(':checked')){
		$('.jobCapperPendingCheckBox').prop('checked',true);
	}else{
		$('.jobCapperPendingCheckBox').prop('checked',false);
	}
});

//getUndepositedRecords ajax method
function getUndepositedRecords(){
	$.ajax({
		type:'post',
		url:jobCapperBaseUrl+'payments/getUndepositedRecords',
		data:{undeposit_payment:1,AccountID:$("#globalAccountId").val()},
		datatype:'text/html',
		success:function(response){
			if($.trim(response)!=''){
				
				pendingDeposits=$.parseJSON(response);
				//alert(pendingDeposits);
				//console.dir(pendingDeposits[0].JobBaseID);
				var pendingDepositHtml=pendingPaymentsIteration();
				
				$('#jobCapPendingDeposit').empty();
				if($('#jobCapPendingDeposit').is(':empty')){
					$('#jobCapPendingDeposit').html(pendingDepositHtml);
					display_no_option();
				}
				
			}
		}
	});
}

//pendingPaymentsIteration(loop)
function pendingPaymentsIteration(){
	var pendingDepositHtml;
	if(pendingDeposits && pendingDeposits.length>0){
		$.each(pendingDeposits,function(index,deposits){
				
				pendingDepositHtml+=getPendingDepositHtml(pendingDeposits[index]);
				//alert(pendingDepositHtml);
				
		});
		
		//console.dir(pendingDepositHtml);
	}
	
	return pendingDepositHtml;
}

function getPendingDepositHtml(singlePending){
	var paymentID=singlePending.PaymentID;
	var JobBaseID=singlePending.JobBaseID;
	//td each without action
	$("#hiddenpendingDeposit tr td:not(.action)").each(function(){
		var tdId=$(this).attr('id');
		var tdClass=$(this).attr('class');
		var trId="uc-"+paymentID;
		$(this).parent('tr').attr('id',trId);
		$(this).parent('tr').attr('data-job_bsid',JobBaseID);
		switch(tdClass){
			case 'hiddenpendingCheckbox':
			$(this).find("input").attr("id",paymentID);
			break;
			case 'hiddenpendingClientname':
			$(this).html(singlePending.ClientName);
			break;
			case 'hiddenpendingAmount':
			$(this).html(accounting.formatMoney(singlePending.Amount));
			break;
			case 'hiddenpendingJobNumber':
			$(this).html('<a data-hiddenpendingJobNumber="'+singlePending.JobPreset+"-"+singlePending.JobNumber+'" href="'+JOBVIEWLINK+'/'+JobBaseID+'" title="" class="">'+singlePending.JobPreset+"-"+singlePending.JobNumber+'</a>');
			//$(this).html(singlePending.JobPreset+"-"+singlePending.JobNumber);
			break;
			case 'hiddenpendingDate':
			var date=singlePending.Date.split("-");
			$(this).html(date[1]+"/"+date[2]+"/"+date[0]);
			break;
			
		}
		
		if($.inArray(paymentID,deletedPaymentsId)=='-1'){
			deletedPaymentsId.push(paymentID);
			$('#hiddenPaymentIds').val(deletedPaymentsId.toString());
		}
	});
	
	//td each withaction
	$("#hiddenpendingDeposit tr td.hiddenpendingActions a").each(function(){
		$(this).attr("data-id",paymentID);
			$(this).attr("data-JobBaseID",JobBaseID);
		switch($(this).attr('title')){
			case 'view payment':
			$(this).attr("onclick","getDepositLeft(this,'"+paymentID+"')");
			
			break;
			case 'edit payment':
			$(this).attr("onclick","deletedUndepositPayment(this,'"+paymentID+"')");
			break;
		}
	});
	return $("#hiddenpendingDeposit tbody").html();
}
