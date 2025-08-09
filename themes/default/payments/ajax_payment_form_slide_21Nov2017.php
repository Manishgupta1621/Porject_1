<?php include 'paymentJS.php';
$pageFrom = '';
$pageFrom = $this->input->get('from');
if(isset($pageFrom) && $pageFrom!="") {
$actionUrl = site_url('edit-payment/'.$payment_id.'?from=view');
}else {
	$actionUrl = site_url('edit-payment/'.$payment_id);
}
if($paymentData[0]['Direction'] == 'Received'){  ?>

<?php } ?>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>

<style>
.ui-autocomplete {
	z-index: 2150000000 !important;
}
</style>
<!--make deposit funds-->

<form name="payment_data_form" action="" method="post" class="payment_common_slide_hide" id="payment_data_form" data-toggle="validator">
  <input type="hidden" name="actionType" id="actionType" value="add">
  <input type="hidden" name="paymentMiscellaneousID" id="paymentMiscellaneousID" value="">
  <input type="hidden" name="payment_id" id="payment_id" >
  <input type="hidden" name="paymentCategoryValue" id="paymentCategoryValue" value=""/>
  <div class="top-margin">
  <div class="slider_content_row print_check" align="right">
 <a href="javascript:void(0)" class="btn blackbtn top-margin desktop_only" id="PrintExpenses" title="Print Check"><i class="fa fa-print"></i> &nbsp;Print Check</a>
  </div>
    <div class="slider_content_row">
      <label>Payee<span class="color-red">*</span></label>
      <div class="slider_txtfield">
        <input type="text" class="form-control entity_name" name="entity_name" id="entity_name"  value="">
        <input type="hidden" class="form-control entity_id" name="entity_id" id="entity_id"  value="">
        <input type="hidden" class="form-control jobbase_entity_id" name="jobbase_entity_id" id="jobbase_entity_id"  value="">
        <input type="hidden" class="form-control ajaxpageFrom" name="ajaxpageFrom" id="ajaxpageFrom"  value="">
      </div>
      <div class="help-block with-errors"></div>
    </div>
    <div class="slider_content_row fromaccount_rec">
      <label>Account <span class="color-red">*</span></label>
      <div class="slider_txtfield">
	  <?php
	  //pr($AccountOption); die();
	 
	  ?>
        <select class="form-control" name="account_payment_id" id="account_payment_id">
          <option value=""></option>
          <?php
		  foreach($AccountOption as $option){
			$accountType=$option['Type'];
			$accountCategory=$option['Category'];
		  ?>
          <option class="jobcapperAccountJob" data-type="<?php echo $accountType?>" data-category="<?php echo $accountCategory?>" value="<?php echo $option['AccountID'];?>"><?php echo $option['Name'];?></option>
          <?php  } ?>
        </select>
      </div>
      <div class="help-block with-errors"></div>
    </div>
    <div class="slider_content_row">
      <label>Payment Category <span class="color-red">*</span></label>
      <div class="slider_txtfield">
        <select class="form-control" name="payment_category" id="payment_category">
          <option value=""></option>
          <?php
							 // echo "<pre>";print_r($PaymentCategories);
							  foreach($PaymentCategories_expense as $payment_category){
									$selectedCategory='';
									if($this->input->post('payment_category') == $payment_category['ID'] ){
										$selectedCategory='selected="selected"';

										}
										if($paymentData[0]['CategoryID'] == $payment_category['ID'] ){
										$selectedCategory='selected="selected"';

										}

										?>
          <option value="<?php echo $payment_category['Number'];?>"
							  <?php echo $selectedCategory;?> class="payment_<?php echo $payment_category['Type']?>"><?php echo $payment_category['Number']."-".$payment_category['Name'];?></option>
          <?php } ?>
        </select>
      </div>
      <div class="help-block with-errors"></div>
    </div>
    <div class="slider_content_row">
      <label>Date<span class="color-red">*</span></label>
      <div class="slider_txtfield">
        <input type="text" class="form-control" name="payment_date" id="payment_date_edit"  value="">
        <?php //echo form_error('payment_date','<p class="error">','</p>');?>
      </div>
      <div class="help-block with-errors"></div>
    </div>
    <div class="slider_content_row">
      <label>Amount<span class="color-red">*</span></label>
      <div class="slider_txtfield">
        <input type="text" name="amount" id="amount" placeholder="$" maxlength="15" class="form-control curMask" value="">
      </div>
      <div class="help-block with-errors"></div>
    </div>
    <div class="slider_content_row slider_content_refund">
      <label>Return Amount<span class="color-red">*</span></label>
      <div class="slider_txtfield">
        <input type="checkbox" name="return_amount" id="return_amount">
        &nbsp;(Check if this is a return or refund)</div>
      <div class="help-block with-errors"></div>
    </div>
    <div class="slider_content_row">
      <label>Payment Type</label>
      <div class="slider_txtfield">
        <select class="form-control" name="payment_type" id="payment_type"  onchange="change_payment_type(this.value)">
          <option value=""></option>
          <?php
						foreach($PaymentType as $type) {
							$selectedPaymentType = '';
						if($type['Name']=='Check') {
							//$selectedPaymentType = 'selected="selected"';
						}
						if(isset($_POST['payment_type']) && $_POST['payment_type']!="" && $_POST['payment_type']==$type['ID']) {
							//$selectedPaymentType = 'selected="selected"';
						}
						echo '<option value="'.$type['ID'].'" '.$selectedPaymentType.'>'.$type['Name'].'</option>';
						}  ?>
        </select>
      </div>
      <div class="help-block with-errors"></div>
	  
		  <div id="splitcheck_div">
			<input type="checkbox" id="splitcheck" name="splitcheck" value="1" <?php if($splitpayment->ID){echo 'checked';}?>> &nbsp; Split Check &nbsp; 
			<span id="splitcheckoption1" style="display:none">
			<input class="btn greenbtn mrg_btn_top" type="button" value="Browse Split Check" id="jobCapperJoballchecknum">
			</span>
		   </div>
  
    </div>
    <div class="slider_content_row" id="payment_check_option" style="display:none;">
      <label>Check#<span class="color-red">*</span></label>
      <div class="slider_txtfield">
        <input type="text" class="form-control" name="check" id="check" maxlength="15" value="">
      </div>
      <div class="help-block with-errors"></div>
	  
	  <div id="splitcheckoption" style="display:none">
	  <label>Select Split Check:</label>
		<?php
		//print_r($paymentData[0]);
		?>
		<select id="parentid" name="parentid"  onchange="setchecknum(this)">
		<option value="">Add New Split Check</option>
		 <?php 
			
			if($splitCheckNumAllListDROP){
			foreach($splitCheckNumAllListDROP as $splitdataArr1){
			//<th class="col-md-30">Paid to </th>
			//pr($splitpaymentlist);
			if($splitdataArr1){
			foreach($splitdataArr1 as $splitdata1){
			 /* <td class="col-md-30"><?php echo $splitdata1["Ename"]  ;?></td> */
			?>
			<option data-check="<?php echo $splitdata1["CheckNum"]; ?>" value="<?php echo $splitdata1["ParentID"]; ?>" <?php if($splitdata1["ParentID"]==$splitpayment->SPLITID){echo 'selected="selected"';}?>>Split Check <?php echo $splitdata1["ParentID"]; ?> Check #<?php echo $splitdata1["CheckNum"]; ?></option>
			<?php }}}} ?>
		</select>
		</div>
    </div>
    <div class="slider_content_row" id="comment_section" style="display:none;">
      <label>Direction<span class="color-red">*</span></label>
      <div class="slider_txtfield">
        <select class="form-control disable_select" name="direction" id="direction" onchange="validateDirection(this.value)">
          <option value=""></option>
          <?php
$DirectionType = $this->config->item('DirectionType');
foreach($DirectionType as $key=>$value) {
$selectedDirectionType = '';
if(isset($paymentData[0]['Direction']) && $paymentData[0]['Direction']!="" && $paymentData[0]['Direction']==$key) {
$selectedDirectionType = 'selected="selected"';
}
echo '<option value="'.$key.'" '.$selectedDirectionType.'>'.$value.'</option>';
}
?>
        </select>
      </div>
      <div class="help-block with-errors"></div>
    </div>
    <div class="slider_content_row" id="comment_section">
      <label>Notes<span class="color-red">*</span></label>
      <div class="slider_txtfield">
        <textarea class="form-control" name="note" id="note"></textarea>
      </div>
      <div class="help-block with-errors"></div>
    </div>
	
    <div class="slider_content_row">
      <input class="double_btn greenbtn" type="button" value="Save" id="QuickPaymentAddSave">
      <button class="double_btn  redbtn" type="button">Cancel</button>
    </div>
	 
	
  </div>
  
  <div class="">
      <div class="col-md-100 col-md-offset-0">
	  <table width="100%" cellspacing="0" cellpadding="0" id="laborpayment_ajax" class="common_table">
      <thead>
        <tr class="header">
          <th class="col-md-20">Date</th>
          <th class="col-md-20">Check </th>
          <th class="col-md-30">Paid to </th>
          <th >Notes</th>
          <th >Amount</th>
        </tr>
	  
		</thead>
      <tbody id="laborPaymentBody"><tr>
		<?php 
		//pr($splitpaymentlist);
		if($splitpaymentlist){
		foreach($splitpaymentlist as $splitdata){
		?>
		<tr>
		  <td class="col-md-20"><?php echo date('m/d/Y',strtotime($splitdata["Date"]));?></td>
          <td class="col-md-20"><?php echo $splitdata["CheckNum"];?> </td>
          <td class="col-md-30"><?php echo $splitdata["Ename"]  ;?></td>
          <td ><?php echo $splitdata["Note"];?></td>
          <td >$<?php echo $splitdata["Amount"];?></td>
		</tr>
		<?php } }?>
	  </tbody>
	 </table>
		
	</div>
	
  </div>
  
</form>

<!--Make Payout-->
<form name="payment_data_form_payout" action="" method="post" class="payment_common_slide_hide small_row_release" id="payment_data_form_payout" data-toggle="validator">
  <div class="row">
    <div class="col-md-100 top-margin">
      <div class="slider_content_row">
        <div class="slider_txtfield">
         <select name="payout_account_first" class="form-control" id="payout_account_first">
            <?php echo getAccountListTypeBalance(array('Liability'))?>
          </select>
        </div>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-md-50 col-sm-50 col-xs-100">
      <input type="radio" class="payoutRadioOption" name="payoutRadioOption" onclick="payoutPayBalance();" checked/>
      &nbsp;Pay Balance</div>
    <div class="col-md-50 col-sm-50 col-xs-100">
      <input type="radio" class="payoutRadioOption" name="payoutRadioOption" onclick="payoutPayOther();"/>
      &nbsp;Pay Other Amount</div>
    <input type="hidden" name="actionType" id="actionType" value="add">
    <input type="hidden" name="paymentMiscellaneousID" id="paymentMiscellaneousID" value="">
    <input type="hidden" name="payment_id" id="payment_id" >
  </div>
  <div class="row top-margin" id="payment_payout_amount">
    <input type="hidden" class="form-control entity_name" name="entity_name" id="entity_name"  value="Cash">
    <input type="hidden" class="form-control entity_id" name="entity_id" id="entity_id"  value="1393">
    <input type="hidden" name="account_payment_id" value="36"/>
    <input type="hidden" name="payment_category" value="32"/>
    <div class="form-group col-md-100">
      <div class="slider_content_row">
        <label>Amount<span class="color-red">*</span></label>
        <div class="slider_txtfield">
          <input type="text" name="amount" id="amount" placeholder="$" maxlength="15" class="form-control curMask" value=""/>
		  <p id="payoutAmountWarning"></p>
        </div>
        <div class="help-block with-errors"></div>
      </div>
    </div>
    <input type="hidden" name="payment_type" value="2"/>
  </div>

  <div class="row">
    <div class="col-md-100">
      <div class="slider_content_row">
        <label class="">Payout: <span id="payout_total_amount"><?php echo "$".number_format($totalDepositAmount,2,'.',',');?></span> from</label>
        <div class="slider_txtfield">
          <select name="deposit_account_id" class="form-control" id="payout_account_id">
            <?php echo getAccountListTypeBalance(array('Asset','Liability'))?>
          </select>
        </div>
      </div>
      <div class="slider_content_row"> <a class="single_btn greenbtn" href="javascript:void(0);" onclick="makePayoutSubmission();" id="makePayoutSubmission">Make Payout</a> <p id="payout_recipient_error" style="color:red;"></p></div>

     </div>
  </div>
  <?php $totalDepositAmount=0;?>
  <div class="mobile_only_table mobile_accordian">
    <div class="table_head_parent">
      <div class="table_row">
        <div class="table_head">Date</div>
        <div class="table_head">Payee</div>
        <div class="table_head">Check Num</div>
        <div class="table_head">Job#</div>
        <div class="table_head">Amount</div>
        <div class="table_head">Action</div>
      </div>
    </div>
    <div class="table_data_parent">
    <div class="accordion">
		<!--<h1>Listing will implement soon</h1>-->
	  </div>
   </div>
  </div>
  <table class="table desktop_table" id="vendorpagetop-deposit">
    <thead>
      <tr class="txtalighright">
        <th>Date</th>
        <th>Payee</th>
        <th>Check Num</th>
        <th>Job#</th>
        <th class="text_align_right">Amount</th>
        <th style="text-align:right;">Action</th>
      </tr>
    </thead>
    <tbody>

    </tbody>

  </table>
</form>

<!--add account form-->
<form name="account_data_form" action="" method="post" class="payment_common_slide_hide" id="account_data_form" data-toggle="validator">
  <input type="hidden" name="accountID" id="accountID" >
  <input type="hidden" name="accountactionType" id="accountactionType" value="add" >
  <div class="row">
    <div class="slider_content_row">
      <label>Name<span class="color-red">*</span></label>
      <div class="slider_txtfield">
        <input type="text" class="form-control account_name" name="account_name" id="account_name"  value=""/>
		<p class="red" id="jobCapperAddAccountError"></p>
      </div>
      <div class="help-block with-errors"></div>
    </div>
	<div class="slider_content_row">
      <label>Type<span class="color-red">*</span></label>
      <div class="slider_txtfield">
	<select class="form-control account_type addAccountChangeType" name="account_type" id="account_type">
			<option value="">Select Type</option>
			<option value="Asset">Asset</option>
			<option value="Liability">Liability</option>
		</select>
      </div>
      <div class="help-block with-errors"></div>
    </div>
	<div class="slider_content_row">
      <label>Category<span class="color-red">*</span></label>
      <div class="slider_txtfield">
		<select class="form-control account_type" name="account_category" id="account_category">
			<?php echo getAllCategory(); ?>
		</select>
      </div>
      <div class="help-block with-errors"></div>
    </div>
	<div class="slider_content_row">
      <label>Date<span class="color-red">*</span></label>
      <div class="slider_txtfield">
		<input type="text" name="date" id="accountDate"/>
      </div>
      <div class="help-block with-errors"></div>
    </div>
    <div class="slider_content_row">
      <label>Balance<span class="color-red">*</span></label>
      <div class="slider_txtfield">
        <input type="text" name="account_balance" id="account_balance" placeholder="$" maxlength="15" class="form-control curMask" value="">
      </div>
      <div class="help-block with-errors"></div>
    </div>
    <div class="slider_content_row">
      <input class="double_btn greenbtn" type="button" value="Save" id="QuickJobCapperAccountAddSave">
      <button class="double_btn  redbtn" type="button">Cancel</button>
    </div>
  </div>
</form>

<!--Transfer fund account-->
<form name="trasfer_fund_data_form" action="" method="post" id="trasfer_fund_data_form" data-toggle="validator" class="payment_common_slide_hide">
  <div class="slider_content_row">
    <label>From<span class="color-red">*</span></label>
    <div class="slider_txtfield">
      <select class="form-control transferAccount" name="from_account" id="from_account" onchange="fromAccount(this.value)">
        <?php
				$cat = "";
				 echo getAccountListType(array('Asset','Liability'), $cat, $_GET['AccountID']);?>
      </select>
    </div>
    <div class="help-block with-errors"></div>
  </div>
  <div class="slider_content_row">
    <label>To<span class="color-red">*</span></label>
    <div class="slider_txtfield">
      <select class="form-control" name="to_account" id="to_account">
        <?php echo getAccountListType(array('Asset','Liability'));?>
      </select>
    </div>
    <div class="help-block with-errors"></div>
  </div>
  <div class="slider_content_row">
    <label>Amount<span class="color-red">*</span></label>
    <div class="slider_txtfield">
      <input type="text" name="balance_account" id="balance_account" placeholder="$" maxlength="15" class="form-control curMask" value="">
    </div>
    <div class="help-block with-errors"></div>
  </div>
  <div class="slider_content_row">
    <input class="double_btn greenbtn" type="button" value="Transfer" id="QuickFundTrasfer">
    <button class="double_btn redbtn" type="button">Cancel</button>
  </div>
</form>

<?php 
include 'ajax_balance_form_slide.php';
?>

</div>





<script type="text/javascript">

function getrec_usertype(objectID){
		var Utype = '<?php echo ROLE_MISCELLANEOUS;?>';
		
		if(objectID=='balance'){
		<?php
		if($this->input->get('entity')=='client'){
		?>
		Utype = '<?php echo ROLE_CLIENT;?>';
		<?php
		}
		
		if($this->input->get('entity')=='vendor'){
		?>
		Utype = '<?php echo ROLE_VENDOR;?>';
		<?php
		}
		if($this->input->get('entity')=='sales'){
		?>
		Utype = '<?php echo COMPANY_ROLE_SALEPERSON;?>';
		<?php
		}
		if($this->input->get('entity')=='manager'){
		?>
		Utype = '<?php echo COMPANY_ROLE_MANAGER;?>';
		<?php
		}
		if($this->input->get('entity')=='subcontract'){
		?>
		Utype = '<?php echo COMPANY_ROLE_SUBCONTRACTOR;?>';
		<?php
		}
		
		if($this->input->get('entity')=='insurance' ){
		?>
		Utype = '<?php echo COMPANY_ROLE_INSURANCEADJUSTER;?>';
		<?php
		}
		
		if($this->input->get('entity')=='owner' ){
		?>
		Utype = '<?php echo COMPANY_ROLE_OWNER;?>';
		<?php
		}
		
		?>
		}
		
		if(objectID=='expense'){
		Utype = '<?php echo ROLE_MISCELLANEOUS;?>';
		}

		getEmpType_balance(Utype);
	}

	
//getEmpType
function getEmpType_balance(empid){
  	$.ajax({ type: "POST",
		url:jobCapperBaseUrl+"jobpayment/getRecipient/"+empid+"?entityid=<?php echo $this->input->get('entityid');?>&entity=<?php echo $this->input->get('entity');?>",
		data: {emptype : empid},
		success: function(resp){
			$('#People_div').html(resp);
		}
	}); 
 }	
	
	
$(document).ready(function(){
/* $("#demo2").maskMoney(); */

$("#jobtype").prop('disabled', true);
$(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});
$(".curMask").maskMoney({thousands:'', decimal:'.',prefix: ' $'});
$("#statustxt").val('');

//set global account id for from dropdown transfer funds
// setTimeout(function(){
// 	//console.log("hey i m here");
// 		$('#trasfer_fund_data_form:last select#from_account option[value="'+GLOBALACCOUNTID+'"]').attr('selected','selected');
// 	}, 2000);

$("#accountDate").datepicker();
$( "#accountDate" ).datepicker( "option", "dateFormat", "mm/dd/y" );

$(".payment_date_add").datepicker();
$( ".payment_date_add" ).datepicker( "option", "dateFormat", "mm/dd/y" );
});

//add account type change add account
$(document).on('change','.addAccountChangeType',function(){
	var selectedVal=$(this).find(':selected').val();
	$('form#account_data_form #account_category option').show();
	$('form#account_data_form #account_category option').hide();
	if(selectedVal=='Asset'){
		$('.addAccountCategory_Asset').show();
	}else{
		$('.addAccountCategory_Liability').show();
	}
});


   // $("#PrintExpenses").click(function(){
	   
	   // $("#PrintExpensesShow").modal('show');
   // });
function pdf_option(val){
$("#OptionEmail").hide();
	if(val == 'view'){	
	//alert('Work in Progress !');
	var myUrl = '<?php echo site_url('viewexpenses/');?>';	

	var entity_name = $("#entity_name").val();
	var account_payment_id = $("#account_payment_id option:selected").text();
	var payment_category = $("#payment_category option:selected").text();	
	var payment_date_edit = $("#payment_date_edit").val();	
	var amount = $("#amount").val();
	var return_amount = $("#return_amount").is(':checked');	
	var payment_type = $("#payment_type option:selected").text();
	var splitcheck = $("#splitcheck").is(':checked');
	var check = $("#check").val();
	var note = $("textarea#note").val();
	
	$.ajax({   
	type: "POST",   
	url:  myUrl,   
	data: {entity_name : entity_name,
	       account_payment_id: account_payment_id,
		   payment_category:payment_category,
		   payment_date_edit:payment_date_edit,
		   amount:amount,
		   return_amount:return_amount,
		   payment_type:payment_type,
		   splitcheck:splitcheck,
		   check:check,
		   note:note
		   },  
	success: function(resp){   
			//window.location=resp;
			window.open(resp, '_blank'); 
		// if(resp == 'true'){
			// $("#mail_success_msg").html("View Job Report(PDF) sent succussfully to your email.");
			 // $('#user_email_address').val('');
			 
		// }

	}   
	});
	}
	if(val == 'download'){	
	//alert('Work in Progress !');
		// var myUrl = '<?php echo site_url('jobs/viewjob/'.$JobBaseID.'?print=yes&option=download');?>';		
		// window.location.href = myUrl;


	}
	if(val == 'email'){
		//alert('Work in Progress !');
		return false;
		// $("#OptionEmail").show();
		
	// $("#OptionEmailSend").show();
	}
	
}
</script>
<div id="PrintExpensesShow" class="modal fade " role="dialog">
<div class="modal-dialog modal-sm">
    <!-- Modal content-->
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Print Expense</h4>
      </div>
      <div class="modal-body">
	  <p id="mail_success_msg" class="success_jc_msg"></p>
        <p>
		<select name="pdf_option" id="jobCapperPrintOption" class="form-control" onchange="pdf_option(this.value)">
		    <option value="" selected="selected">Select Option</option>
			<option value="view">Print</option>
			<option value="email">Email </option>
		</select></p>
		
		<p id="OptionEmail" style="display:none;"><input type="text" name="user_email_address" id="user_email_address" value="" class="form-control" placeholder="Email Address"></p>
		<p id="OptionEmailSend" style="display:none;">
		<a href="javascript:void(0)" name="SendEmail" id="SendEmail" onclick="sendPDF();" class="btn greenbtn btn-action btn-mngnno jobbtn">Send Email</a></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn redbtn" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div></div>


	
<div id="myModal_allchecknum_Option" class="modal fade " role="dialog">
  <div class="modal-dialog modal-lg">
    <!-- Modal content-->
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">All CheckNum</h4>
      </div>
      <div class="modal-body">
	  <p id="mail_success_msg" class="success_jc_msg"></p>
        <p>
		
		<div class="col-md-100 col-md-offset-0" id="accordion">
	 
	  
	  <?php 
		//pr($splitpaymentlist);
		if($splitCheckNumAllList){
		foreach($splitCheckNumAllList as $splitdataArr){
		
		?> 
		<table width="100%" cellspacing="0" cellpadding="0" id="laborpayment" class="common_table tbl-accordion-nested">
      <thead>
        <tr class="header">
          <th class="col-md-20">Date</th>
          <th class="col-md-20">Check </th>
         
          <th >Notes</th>
          <th >Amount</th>
          <th >Option</th>
        </tr>
	  
		</thead>
      <tbody id="laborPaymentBody">
		<?php  //<th class="col-md-30">Paid to </th>
		//pr($splitpaymentlist);
		if($splitdataArr){
		foreach($splitdataArr as $splitdata){
		 /* <td class="col-md-30"><?php echo $splitdata["Ename"]  ;?></td> */
		?>
		
		<tr>
		  <td class="col-md-20"><?php echo date('m/d/Y',strtotime($splitdata["Date"]));?></td>
          <td class="col-md-20"><?php echo $splitdata["CheckNum"];?> </td>
         
          <td ><?php echo $splitdata["Note"];?></td>
          <td >$<?php echo $splitdata["Amount"];?></td>
		  <td style="width:18%"><a onclick="editClientPayment('<?php echo site_url();?>jobpayment/edit/<?php echo $splitdata["PaymentID"];?>?from=viewjob&param=<?php echo $_GET['param'];?>','Client','jobViewClientPayment','<?php echo $splitdata["PaymentID"];?>',this)" href="javascript:void(0);" title="Edit payment" class="editAction"><span class="fa fa-edit table_ico yellow_ico"></span></a>
		  <a onclick="deleteSlidePayment(this,'<?php echo site_url();?>jobpayment/delete/<?php echo $splitdata["PaymentID"];?>?from=viewjob&param=<?php echo $_GET['param'];?>')" class="deleteAction" title="Delete payment" href="javascript:void(0);"><span class="fa fa-close table_ico red_ico"></span></a>
		  <a onclick="deleteSlidePayment(this,'<?php echo site_url();?>jobpayment/delete/<?php echo $splitdata["PaymentID"];?>?from=viewjob&param=<?php echo $_GET['param'];?>')" class="deleteAction" title="Delete payment" href="javascript:void(0);"><span class="fa fa-close table_ico red_ico"></span></a>
		  </td>
		</tr>
		<?php } }else{
		echo '<tr><td colspan="6">No Record(s) found</td></tr>';
		}?>
	  </tbody> </table>
	  <?php } }?>
	
		
	</div>
		
		
		
      </div>
      <div class="modal-footer">
        <button type="button" class="btn redbtn" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
