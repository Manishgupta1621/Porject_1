
	<script type="text/javascript">	
	
// Datepicker Popups calender to Choose date.
	$(function() {
		$("#account_create_date").datepicker({changeYear: true});
			$( "#account_create_date" ).datepicker( "option", "dateFormat", "m/d/y" );
			
			
	
		});	
	
	</script>

<div class="modal fade" id="ajax_account_form" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
        <h4 id="myModalLabel1" class="modal-title">Add Account</h4>
      </div>
      <div class="modal-body">
        <form name="account_data_form_edit" action="" method="post" id="account_data_form_edit" data-toggle="validator">
          <input type="hidden" name="accountID" id="accountID" >
		  <input type="hidden" name="accountPaymentID" id="accountPaymentID" value="">
          <input type="hidden" name="accountactionType" id="accountactionType" value="add" >
		  <input type="hidden" name="urlaccountid" id="urlaccountid" value="<?php echo $this->input->get('AccountID');?>" >
          <div class="row">
            <div class="form-group col-md-50">
              <div class="slider_content_row_2">
                <label>Name<span class="color-red">*</span></label>
                <div class="slider_txtfield">
                  <input type="text" class="form-control account_name" name="account_name" id="account_name"  value="">
                </div>
                <div class="help-block with-errors"></div>
              </div>
            </div>
            <div class="form-group col-md-50">
              <div class="slider_content_row_2">
                <label>Balance<span class="color-red">*</span></label>
                <div class="slider_txtfield">
                  <input type="text" name="account_balance" id="account_balance" placeholder="$" maxlength="15" class="form-control curMask account_balance" value="">
                </div>
                <div class="help-block with-errors"></div>
              </div>
            </div>
			
			<div class="form-group col-md-50">
              <div class="slider_content_row_2">
                <label>Date<span class="color-red">*</span></label>
                <div class="slider_txtfield">
                  <input type="text" name="date" id="account_create_date" placeholder="" maxlength="15" class="form-control " value="">
                </div>
                <div class="help-block with-errors"></div>
              </div>
            </div>
			
			
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="slider_content_row_2">
          <input class="single_btn redbtn" type="button" value="Delete Account" id="QuickAccountDelete" >
        </div>
        <div class="slider_content_row_2">

          <input class="double_btn redbtn" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
          <input class="double_btn greenbtn" type="button" value="Save" id="QuickAccountAddSave">
		  
        </div>
		
		
      </div>
    </div>
  </div>
</div>
<!--Start Transfer Payment Account Form-->
<div class="modal fade" id="ajax_tranfer_payment_form" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
        <h4 id="myModalLabel1" class="modal-title">Transfer Payment</h4>
      </div>
      <div class="modal-body">
        <form name="account_data_form" action="" method="post" id="tranfer_payment_form" data-toggle="validator">
          <div class="row">
            <div class="form-group col-md-50">
              <label>Accounts<span class="color-red">*</span></label>
              <select name="trasfer_payment_account_id" id="trasfer_payment_account_id"  class="form-control ">
                <option value="">Select Account</option>
                <?php 
				  foreach($AccountOption as $rec) {
				  ?>
                <option value="<?php echo $rec['AccountID'];?>" ><?php echo $rec['Name'];?> <?php echo ($rec['Balance']=='')?'$0.00':'$'.$rec['Balance']?></option>
                <?php } ?>
              </select>
              <div class="help-block with-errors"></div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="col-md-100">
          <div class="col-md-78">
            <input class="btn redbtn mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
            <input class="btn greenbtn mrg_btn_top" type="button" value="Transfer Payment" id="QuickTransferPaymentAccount">
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!--End Transfer Payment Account Form--> 

<script type="text/javascript">
function accountAction(targetID,pageaction,objectID,typeVal){   
		$('#ajax_account_form').modal('show');		
   }
$(document).ready(function (){
  	$(document).on("click", ".open-AddDialogAccount", function () {			
  			$("#account_balance").val('$0.00');
            $("#account_name").val('');  
				///$("#QuickAccountDelete").hide();
			$("#account_name").prop('disabled', false);
			 $("#accountactionType").val('add');  
			$("#myModalLabel1").html("Add Account");
			$("#accountID").val('');
	});
	
	$(function() {	
//	$("#task_start_date").datepicker( startDate: date );
		$( "#payment_date_edit" ).datepicker( {
				minDate: 0,
				dateFormat : "dd/mm/y"
        } );
		
	});
	$('#QuickAccountDelete').click( function() {
		balanceAccount = $("#total_account_balance_for_delete").val();
		
		
		if(parseInt(balanceAccount) > parseInt(0) ){	
			alert("The balance must be 0.00 to delete an account");
			return false;
		}
		
		if(parseInt(balanceAccount) < parseInt(0) ){	
			alert("The balance must be 0.00 to delete an account.your balance is negative ");
			return false;
		}
		name = $("#accountOptionID option:selected").text();
		if (confirm('Please confirm that you want to delete "'+name+'" Account')) {
			
			var accountNumberId = $('form#account_data_form_edit input#accountID').val();
			var accountId = '<?php echo $_GET["AccountID"];?>';
			if(accountId==''){
			accountId = $('form#account_data_form_edit input#urlaccountid').val();
			}
			
      		$.ajax({    type: "POST",
						data: {account_id : accountId, accountNumberId:accountNumberId},	
          				url:  "<?php echo site_url('payments/delete_account');?>",
          				dataType: "json",					
          				success: function(data){
						
							if(data.status=='permanent'){
							alert('This is parmanent account can not delete this');
							}else{
							$("#accountOptionID option[value='"+$("#accountID").val()+"']").remove();
							accountOption("All");
							}
								
						},
						
          		});
			  
				$('#ajax_account_form').modal('hide');
			jQuery(document).ajaxStart(function () {	  //show ajax indicator
					ajaxindicatorstart('loading data.. please wait..');
			  }).ajaxStop(function () {	  //hide ajax indicator
					ajaxindicatorstop();
			  });
		 } 
      		//e.preventDefault();
		});
		
		// Payment Transfer Start 
		
		$('#QuickTransferPaymentAccount').click( function() {			
			var trasfer_payment_account_id = $("#trasfer_payment_account_id").val();
			if(trasfer_payment_account_id == ''){
				$('#trasfer_payment_account_id').css('border-color','red');
				return false;
			}else{
				$('#trasfer_payment_account_id').css('border-color','');
			}
			var recordIds = [];
			$(".checkboxInner").each(function () {
				if ($(this).is(":checked")) {
					recordIds.push($(this).val());
				}
			});
			
      		$.ajax({    type: "POST",
						data: {recordIds: recordIds,trasfer_payment_account_id:trasfer_payment_account_id},
          				url:  "<?php echo site_url('payments/transfer_payment_account');?>",
          				dataType: "json",					
          				success: function(resp){
							window.location.reload();
						}
          		});
			  
			$('#ajax_account_form').modal('hide');
			hideRightSlide();
			jQuery(document).ajaxStart(function () {	  //show ajax indicator
					ajaxindicatorstart('loading data.. please wait..');
			  }).ajaxStop(function () {	  //hide ajax indicator
					ajaxindicatorstop();
			  });
      		//e.preventDefault();
		});
		
		// end Payment Transfer End
		
		
		$('#QuickJobCapperAccountAddSave').click( function() {
		
			var account_balance = $("#account_balance").val();
			var account_name = $( "#account_name").val();
			var account_type = $( "#account_type").val();
			var account_category = $( "#account_category").val();
			var accountDate = $( "#accountDate").val();
			var jobCapperAddAccountError=1;
			if(account_balance == ''){
				$('#account_balance').css('border-color','red');
				//return false;
			}else{
				$('#account_balance').css('border-color','');
			}
			if(account_name == ''){
				$('#account_name').css('border-color','red');
				return false;
			}else{
				$('#account_name').css('border-color','');
			}
			if(account_type == ''){
				$('#account_type').css('border-color','red');
				return false;
			}else{
				$('#account_type').css('border-color','');
			}
			verifyCompanyAccount(account_name);
			
      		//e.preventDefault();
		});
  });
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
			$.ajax({    type: "POST",
							data: $("#account_data_form").serialize(),
							url:  jobCapperBaseUrl+"payments/save_account",
							dataType: "json",					
							success: function(resp){
								window.location.href=jobCapperBaseUrl+"payments/index?AccountID="+resp;
								console.log(resp);
							}
					});
			  
			$('#ajax_account_form').modal('hide');
			hideRightSlide();
			jQuery(document).ajaxStart(function () {	  //show ajax indicator
					ajaxindicatorstart('loading data.. please wait..');
			  }).ajaxStop(function () {	  //hide ajax indicator
					ajaxindicatorstop();
			  });
			 }
			}
        });
}
     var sortSelectBoxOption = function (select, attr, order) {
    if(attr === 'text'){
        if(order === 'asc'){
            $(select).html($(select).children('option').sort(function (x, y) {
                return $(x).text().toUpperCase() < $(y).text().toUpperCase() ? -1 : 1;
            }));
            $(select).get(0).selectedIndex = 0;
            //e.preventDefault();
        }// end asc
        if(order === 'desc'){
            $(select).html($(select).children('option').sort(function (y, x) {
                return $(x).text().toUpperCase() < $(y).text().toUpperCase() ? -1 : 1;
            }));
            $(select).get(0).selectedIndex = 0;
           // e.preventDefault();
        }// end desc
    }
};  
  
 function ajaxindicatorstart(text){
		if(jQuery('body').find('#resultLoading').attr('id') != 'resultLoading'){
		jQuery('body').append('<div id="resultLoading" style="display:none"><div><img src="<?php echo SITE_THEME;?>default/assets/img/ajax-loader.gif"><div>'+text+'</div></div><div class="bg"></div></div>');		}
		jQuery('#resultLoading').css({
			'width':'100%',
			'height':'100%',
			'position':'fixed',
			'z-index':'10000000',
			'top':'0',
			'left':'0',
			'right':'0',			'bottom':'0',
			'margin':'auto'
		});
		jQuery('#resultLoading .bg').css({			'background':'#000000',
			'opacity':'0.7',
			'width':'100%',
			'height':'100%',
			'position':'absolute',
			'top':'0'
		});		
		jQuery('#resultLoading>div:first').css({
			'width': '250px',
			'height':'75px',
			'text-align': 'center',
			'position': 'fixed',
			'top':'0',
			'left':'0',
			'right':'0',
			'bottom':'0',
			'margin':'auto',
			'font-size':'16px',
			'z-index':'10',
			'color':'#ffffff'
		});
	    jQuery('#resultLoading .bg').height('100%');
        jQuery('#resultLoading').fadeIn(300);
	    jQuery('body').css('cursor', 'wait');
	}
	function ajaxindicatorstop(){
	    jQuery('#resultLoading .bg').height('100%');
        jQuery('#resultLoading').fadeOut(300);
	    jQuery('body').css('cursor', 'default');
	}
	
	function edit_account_section(account_id){	
		$("#myModalLabel").html("Edit Account");
		$.ajax({
			type: "POST",
			url:  "<?php echo site_url('payments/account_info');?>",
			data: {account_id : account_id},	
			dataType: "json",
			success: function(accountData){
			
				$('form#account_data_form_edit input#account_balance').val(accountData.account_balance);
				$('form#account_data_form_edit input#account_name').val(accountData.account_name);
				$('form#account_data_form_edit input#urlaccountid').val(accountData.account_number);
				$('form#account_data_form_edit input#accountID').val(accountData.accountID);
				$('form#account_data_form_edit input#accountPaymentID').val(accountData.accountPaymentID);
				$('form#account_data_form_edit input#account_create_date').val(accountData.Date);
				if(accountData.accountIsPermanent==false){ $("#QuickAccountDelete").show(); }
				$("#myModalLabel1").html("Edit Account");
				$("#accountactionType").val("edit");
				
			},
			complete:function(res){
				$('#ajax_account_form').modal('show');
			}	
		});
	}
	
	$(document).on("click","#QuickAccountAddSave",function(){
		
		
		
		$.ajax({
			type: "post",
			url:  "<?php echo site_url('payments/editAccountSave');?>",
			data: $('#account_data_form_edit').serialize(),	
			datatype: "text/html",
			success: function(accountData){
				//alert();
				$('#ajax_account_form').modal('hide');
				location.reload();
			}
		});
	});

 //hide account cancel
$(document).on("click","#account_data_form button.double_btn.redbtn",function(){
	hideRightSlide();
});
	</script>