<link href="<?php echo SITE_THEME;?>default/assets/css/parsley.css"  rel="stylesheet" media="screen"  />
<script>
  $(function() {
    $( "#payment_date_edit_deposit" ).datepicker({changeYear: true,yearRange: "1950:2050,9999"});
    
  });
  
 var JOBVIEWLINK = '<?php echo site_url('view-job/');?>'; 
  
  </script>
<?php
//pr($this->session->all_userdata());die;
?>
<table style="display:none;" id="hiddenpastDeposit">
	<tr>
		<td></td>
		<td class="date text-success" id="pastDepositDate"></td>
		<td scope="row" class="payee" id="pastDepositedPayee"></td>
		<td class="amount text_align_right" id="pastDepositedAmount"></td>
		<td style="vertical-align: middle;text-align:right;" class="action text-muted force_right" id="pastDepositedAction">
			<a  href="javascript:void(0);" id="row_modal_1"  class="open-AddDialog editAction" data-toggle="modal" data-target="#ajax_payment_form" title='Edit Payment'> <i class="fa fa-edit table_ico yellow_ico" title="Edit"></i> </a>
			<a class="deleteAction" href="javascript:void(0);" title="Delete"><i class="fa fa-close table_ico red_ico"  title="Delete"></i></a>
		</td>
	</tr>
</table>
<table style="display:none;" id="hiddenpendingDeposit">
	<tr>
		<td class="hiddenpendingCheckbox">
			<input type="checkbox" class="jobCapperPendingCheckBox" id="">
		</td>
		<td class="hiddenpendingClientname" id="depositTableClientName"></td>
		<td class="hiddenpendingAmount" id="depositTableAmount"></td>
		<td class="hiddenpendingJobNumber" id="depositTableJobNumber"></td>
		<td class="hiddenpendingDate" id="depositTableDate"></td>
		<td class="hiddenpendingActions" id="depositTableActions" style="display:none;">
			<a class="table_ico fa fa-search green_ico" title="view payment" href="javascript:void(0);"></a>
			<a class="table_ico fa fa-close red_ico" title="edit payment" href="javascript:void(0);"></a>
		</td>
		
	</tr>
</table>

<div class="deposit_slip_row">
  <div class="deposit_slip">
    <h1>deposit slip</h1>
	<?php
	if(isset($_GET["debug"]) && $_GET["debug"]=='yes'){
	echo '<pre>';
	echo '<strong> Company Detail </strong><br />';
	print_r($CompanyName);
	
	echo '<strong> Recipient List </strong><br />';
	print_r($get_recipitent_list);
	
	echo '<strong> Payment Type </strong><br />';
	print_r($PaymentType);
	
	echo '<strong> Payment Categories </strong><br />';
	print_r($PaymentCategories);
	
	echo '<strong> Account Option </strong><br />';
	print_r($AccountOption);
	
	echo '<strong> Company Addresses </strong><br />';
	print_r($CompanyAddresses);
	
	echo '<strong> Current Balance Amount </strong><br />';
	print_r($currentBalanceAmount);
	
	echo '<strong> Total Balance Amount </strong><br />';
	print_r($totalBalanceAmount);
	
	echo '<strong> Records Undeposit </strong><br />';
	print_r($getRecordsUndeposit);
	
	echo '<strong> Records Deposited </strong><br />';
	print_r($getRecordsDeposited);
	
	echo '<strong> Undeposited Account Name </strong><br />';
	print_r($UndepositedAccountName);
	
	echo '<strong> Records Payout </strong><br />';
	print_r($getRecordsPayout);
	
	echo '<strong> sumCashBack payment </strong><br />';
	print_r($sumCashBackpayment);
	
	echo '<strong> sumDeposit Cash payment </strong><br />';
	print_r($sumDepositCashpayment);
	
	echo '<strong> Balance Amount </strong><br />';
	print_r($BalanceAmount);
	
	echo '<strong> Payment Records </strong><br />';
	print_r($paymentRecords);
	
	echo '<strong> sort Order Date </strong><br />';
	print_r($sortOrderDate);
	
	echo '<strong> sort Order Direction </strong><br />';
	print_r($sortOrderDirection);
	
	echo '<strong> sort Order CheckNum </strong><br />';
	print_r($sortOrderCheckNum);
	
	echo '<strong> sort Order Note </strong><br />';
	print_r($sortOrderNote);
	
	echo '<strong> sort Order Amount </strong><br />';
	print_r($sortOrderAmount);
	
	echo '<strong> sort Order Name </strong><br />';
	print_r($sortOrderName);
	
	echo '<strong> sort Order From Name </strong><br />';
	print_r($sortOrderFromName);
	
	echo '<strong> sort Order Client Name </strong><br />';
	print_r($sortOrderClientName);
	
	echo '<strong> show Cursor Client Name </strong><br />';
	print_r($showCursorClientName);
	
	echo '<strong> show Cursor </strong><br />';
	print_r($showCursor);
	
	echo '<strong> show Cursor Direction </strong><br />';
	print_r($showCursorDirection);
	
	echo '<strong> show Cursor CheckNum </strong><br />';
	print_r($showCursorCheckNum);
	
	echo '<strong> show Cursor Note </strong><br />';
	print_r($showCursorNote);
	
	echo '<strong> show Cursor Amount </strong><br />';
	print_r($showCursorAmount);
	
	echo '<strong> show Cursor Name </strong><br />';
	print_r($showCursorName);
	
	echo '<strong> show CursorFrom Name </strong><br />';
	print_r($showCursorFromName);
	
	echo '<strong>  Company Role </strong><br />';
	print_r($CompanyRole);
	
	echo '<strong>  paging result start </strong><br />';
	print_r($paging_result_start);
	
	echo '<strong>  paging result end </strong><br />';
	print_r($paging_result_end);
	
	echo '<strong>  paging result total </strong><br />';
	print_r($paging_result_total);
	
	echo '<strong>  Undeposited ID </strong><br />';
	print_r($UndepositedID);
	
	echo '<strong>  Account Payable ID  </strong><br />';
	print_r($AccountPayableID);
	
	
	echo '</pre>';
	}
	?>
    <div class="deposit_slip_content">
      <div class="deposit_slip_left">
          <div class="deposit_details_company">
			<?php echo (isset($CompanyName[0]['Name']))?"<B>".$CompanyName[0]['Name']."</b>":'';?>
          </div>
          <div class="deposit_details_company">
            <?php echo (isset($CompanyAddresses[0]['AddressLine1']))?$CompanyAddresses[0]['AddressLine1']:$CompanyAddresses[0]['AddressLine2'];?>
          </div>
		<div class="deposit_details_row" >
          <label>Date</label>
          <div class="deposit_details">
            <input type="text" id="payment_date_edit_deposit" placeholder="" class="" value="" data-parsley-required="true"/>
          </div>
        </div>
		
        <div class="deposit_details_row">
          <label>deposit to</label>
          <div class="deposit_details">
		 
            <select class="" id="deposit_account_id" data-parsley-required="true" data-parsley-error-message="The field is required">
				<option class="withoutclientpayment" style="display:none" value="no account">No Account</option>
				<?php echo getAccountListTypeBalance(array('Asset','Liability'),'Bank', '', 'deposit_slip'); ?>
            </select>
          </div>
        </div>
        <div class="deposit_inner_recipient"  style="display:none">
          <h5> From: <i class="depositSlipText depositSlipFromName"></i><span>Job #:<i class="depositSlipText depositSlipJobNumber" ></i></span></h5>
          
          <div class="deposit_inner_recipient_data small_row_release">
            <div class="row top-margin">
            
            <div class="col-md-30 col-md-offset-70 col-sm-40 col-sm-offset-60 col-xs-50 col-xs-offset-50 small_row_release">
            <div class="row">
            <div class="col-xs-100 col-md-25 col-sm-25"><label>DATE</label></div>
            <div class="col-xs-100 col-md-75 col-sm-75"><input type="text" class="only_line fill_input depositSlipDate deposit_reset_val" placeholder="" readonly/></div>
             </div>
             </div> </div>
             
             
             
             
              <div class="row top-margin">
              
              
              <div class="col-md-70 col-sm-50 col-xs-100 small_row_release"> <div class="row">
            <div class="col-xs-100 col-md-30 col-sm-30"><label>pay to the order of</label></div>
            <div class="col-xs-100 col-md-70 col-sm-70"><input type="text" id="depositSlipLocation" class="only_line fill_input" placeholder="" value="" readonly/></div></div>
            </div>
            
            
            <div class="col-md-30 col-sm-50 col-xs-100 small_row_release">
            <div class="row">
            
            <div class="col-xs-100 col-md-100 col-sm-100 dollar_bg"><i class="fa fa-dollar"></i><input type="text" class="fill_input depositSlipAmount deposit_reset_val" placeholder="" readonly/></div></div>
            </div>
            
            
             </div>
             
             
               <div class="row top-margin">
           
            <div class="col-xs-100 col-md-85 col-sm-80"><input type="text" class="only_line fill_input depositSlipAmountWord deposit_reset_val" placeholder="" readonly/></div>
             <div class="col-xs-100 col-md-15 col-sm-20"><!--<label>dollars</label>--></div>
            </div>
             
             <div class="row top-margin">
            <div class="col-xs-100 col-md-10 col-sm-15"><label>MEMO</label></div>
            <div class="col-xs-100 col-md-90 col-sm-85"><input type="text" class="only_line fill_input depositSlipNote deposit_reset_val" placeholder="" value=""/></div>
            </div>
            
           
          
          </div>
        </div>
      </div>
	  
      <div class="deposit_slip_right">
	  <?php if(!empty($getRecordsUndeposit)){ ?>
			<div class="text-right">
				<a class="btn greenbtn smallbtn btn-action" href="javascript:void(0);" onclick="makeUndepositSubmission();">Make Deposit</a>&nbsp;&nbsp;<a class="btn greenbtn smallbtn btn-action" href="javascript:void(0);" onclick="resetUndeposit();">Reset</a>
			</div>
			<?php }?>
		<div class="loader"><div class="loader-img"></div></div>
		<div id="deposit-slip-inner-content">
        <div class="deposit_slip_right_row top-margin">
          <div class="deposit_slip_right_row_cell col-xs-40">
            <label>CASH</label>
          </div>
          <div class="deposit_slip_right_row_cell col-xs-60 add deposit_slip_right_cash"><input type="text" class="curMask deposit_reset_amount" id="depositSlipCash" value="0.00"/> </div>
        </div><?php
		if(!empty($getRecordsUndeposit)){
			$paymentSubtotal=0;
			$paymentLessCashTotal=$sumCashBackpayment;
			$paymenttotal=0;
			foreach($getRecordsUndeposit as $payment){ 
				$paymentSubtotal+=$payment['Amount'];
		    } 
			$paymenttotal=($paymentSubtotal+$sumDepositCashpayment)-abs($paymentLessCashTotal);
		}?>
        	<input type="hidden" id="hiddenPaymentIds" value=""/>
		<input type="hidden" id="hiddenPaymentTotal" value=""/>
        

        <div class="deposit_slip_right_row">
          <div class="deposit_slip_right_row_cell col-xs-40">
            <label></label>
          </div>
          <div class="deposit_slip_right_row_cell col-xs-60"> </div>
        </div>
        <div class="deposit_slip_right_row">
          <div class="deposit_slip_right_row_cell col-xs-40">
            <label>Subtotal</label>
          </div>
          <div class="deposit_slip_right_row_cell col-xs-60" id="depositSlipSubTotal"><?php echo number_format($paymentSubtotal,2)?></div>
        </div>
        <div class="deposit_slip_right_row">
          <div class="deposit_slip_right_row_cell col-xs-40">
            <label>Less Cash</label>
          </div>
          <div class="deposit_slip_right_row_cell col-xs-60"><input type="text" class="curMask deposit_reset_amount" id="depositSlipLessCash" value="0.00"/></div>
        </div>
        <div class="deposit_slip_right_row">
          <div class="deposit_slip_right_row_cell col-xs-40 total">
            <label class="">TOTAL</label>
          </div>
          <div class="deposit_slip_right_row_cell col-xs-60">
			<strong id="undeposit_total_amount"><?php echo number_format($paymenttotal,2)?></strong> 
		</div>
        </div>
        </div>
		<div class="clear"></div>
		<?php if(!empty($getRecordsUndeposit)){ ?>
			<div class="text-right top-margin">
				<a class="btn greenbtn smallbtn btn-action" href="javascript:void(0);" onclick="makeUndepositSubmission();">Make Deposit</a>&nbsp;&nbsp;<a class="btn greenbtn smallbtn btn-action" href="javascript:void(0);" onclick="resetUndeposit();">Reset</a>
			</div>
			<?php }?>
		</div>
		
	  <div class="depositSlipError text-center red"></div>
	  <div class="depositSlipSucess text-center green"></div>
	  
    </div>
    <div class="clear"></div>
  </div>
  <!--Deposit pending section-->
  <div class="deposit_slip">
    <h1>Undeposited checks (job number-Date)</h1>
		<table class="table zredstyle nomar table-bordered table-striped font-table paymentListTable mobiletable desktop_table">
			<thead>
				<tr class="txtalighright">
					<th><!--<input type="checkbox" id="checkAllUndeposit"/>--><a class="btn greenbtn smallbtn btn-action moveAllPaymentsDeposit" id="" href="javascript:void(0);" onclick="moveAllPaymentsDeposit();">Add All</a>&nbsp;&nbsp;<a class="btn greenbtn smallbtn btn-action moveSelectedPaymentsDeposit" id="" href="javascript:void(0);" onclick="moveSelectedPaymentsDeposit();">Add</a></th>
					<th>Client Name</th>
					<th>Amount</th>
					<th class="text_align_left">Job Number</th>
					<th style="text-align:left;">Date</th>
				</tr>
			</thead>
			<tbody id="jobCapPendingDeposit">
			</tbody>
			<tbody>
        <tr>
          <td colspan="5">
            <div class="add_btn_wrap">
				<a class="btn greenbtn smallbtn btn-action moveSelectedPaymentsDeposit" href="javascript:void(0);" onclick="moveSelectedPaymentsDeposit();">Add</a>&nbsp;&nbsp;<a class="btn greenbtn smallbtn btn-action moveAllPaymentsDeposit" id="" href="javascript:void(0);" onclick="moveAllPaymentsDeposit();">Add All</a>
          </div>
          <span class="responsive_headings"></span><span class="responsive_headings"></span></td>
        </tr>
        
      </tbody>
		</table>
  </div>
  
  <div class="deposit_slip">
    <h1>Past Deposits</h1>
    <div class="deposit_slip_content">
      <!------Deposited listing-->
	  <table class="table zredstyle nomar table-bordered table-striped font-table paymentListTable mobiletable desktop_table" id="vendorpagetop">
		<thead>
			<tr class="txtalighright">
				<th></th>
				<th>Date</th>
				<th>Payee</th>
				<th class="text_align_right">Amount</th>
				<th style="text-align:right;">Action</th>
			</tr>
		</thead>
		<tbody id="pastDepositListing"><?php
			if(check_privileges('payments')==true){
				if(isset($getRecordsDeposited) && $getRecordsDeposited!="") {
					
					foreach($getRecordsDeposited as $record){ ?>
						<tr>
							<td></td>
							<td class="text-success" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>" >
								<?php  echo mdate("m/d/Y",strtotime($record['Date'])); ?>
							</td>
							<td scope="row" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>">
								<?php echo 'Deposited'; ?>
							</td>
							<td scope="row" class="text_align_right" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>"><?php 	 
								echo "<font>$ ".number_format($record['Amount'],2)."</font>";?>
							</td>
							<td style="vertical-align: middle;text-align:right;" class="text-muted force_right jobCapperPayment_<?php echo $record['PaymentID'];?>"><?php 
								if($record['JobBaseID']!="" && $record['JobBaseID']!=NULL) { ?>
									<a href="<?php echo site_url('view-job/'.$record['JobBaseID']);?>" class="" title="view job"><i class="table_ico fa fa-search green_ico" title="view job"></i></a><?php 
								} 
								if(check_privileges('edit-payment')==true){ ?>
									<a  href="#"  onclick="getLeftChildPayments(this,'<?php echo $record['PaymentID']?>')" id="row_modal_1"  class="open-AddDialog editAction" data-id="<?php echo $record['PaymentID'];?>" data-toggle="modal" data-target="#ajax_payment_form" title='Edit Payment '> <i class="fa fa-edit table_ico yellow_ico" title="Edit"></i> </a><?php }	  
								if(check_privileges('delete-payment')==true){ ?>
									<a class="deleteAction" href="javascript:void(0);"><i class="fa fa-close table_ico red_ico"  title="Delete" onclick="deleteDepositedPayment(this,'<?php echo $record['PaymentID']?>')"></i></a><?php 
								}?>
							</td>
						</tr><?php
						
					}
				}
			}
		?></tbody>
	</table>
    </div>
    <div class="clear"></div>
	<input type="hidden" id="globalAccountId" value="<?php echo $this->input->get('AccountID')?>"/>
  </div>
  
  
  
</div>


<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/parsley.js/2.3.7/parsley.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/numeral.js/1.4.5/numeral.min.js"></script>
<script src="<?php echo SITE_THEME;?>default/payments/js/deposit_slip.js" type="text/javascript"></script>

<script type="text/javascript">
var AccountID='';
var DEPOSITSUBTOTAL=0;
var DEPOSITTOTAL=0;
var ONREADYCASH=0;
var ONREADYLESSCASH=0;
var LESSCASHBEFOREKEY=0;
var CASHBEFOREKEY=0;
var DDELETED='';
AccountID='<?php echo $this->input->get('AccountID')?>';
var GLOBALSUBTOTAL=$('#hiddenPaymentTotal').val();
var ISDEPOSITED='<?php echo $this->input->get('deposit')?>';
var DPAYMENTID='<?php echo $this->input->get('pid')?>';
var DDELETED='<?php echo $this->input->get('ddelete')?>';
var editPaymentPrivaledges='<?php echo (check_privileges('edit-payment'))?>';
var deletePaymentPrivaledges='<?php echo (check_privileges('delete-payment'))?>';
var pendingDeposits;
$(function(){
	$("#payment_date_edit_deposit").datepicker("option", "dateFormat", "mm/dd/y");
});
</script>
