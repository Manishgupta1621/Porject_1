<?php 
//include 'paymentJS.php'; 

$showSearchForm = 0;

if(isset($_GET['submit']) && $_GET['submit']!=""){
	$showSearchForm = true;
}

$showSearchFormBottom = 0;

if(isset($_GET['submitBottom']) && $_GET['submitBottom']!=""){

	$showSearchFormBottom = true;

}

?>




<?php 
define('MAINPAGENAME','finance');
if(strstr($_SERVER["HTTP_HOST"],'192.168.5.130')){
//include($_SERVER["DOCUMENT_ROOT"].'/jobcapper/themes/default/jobs/paymentSlideJs.php');
}else{
//include($_SERVER["DOCUMENT_ROOT"].'/themes/default/jobs/paymentSlideJs.php');
}
?>

<table style="display:none;" id="paymentRowHtml">

	<tr>

		<td class="Checkbox">

			<input type="checkbox" name="payment_data[]" class="checkboxInner" value="">

		</td>

		<td class="Date">

		</td>

		<td class="PaymentCategoryName">

		</td>

		<td class="PeopleName">

		</td>

		<td class="CheckNum">

		</td>

		<td class="Job">

		</td>

		<td class="ClientName">

		</td>

		<td class="Amount">

		</td>

		<td class="BalanceAmount">

		</td>

		<td class="Actions">

			<a href="javascript:void(0);" target="_blank" class="table_ico fa fa-search green_ico" title="View Job"> </a>

			<a href="javascript:void(0);" data-target="#ajax_payment_form" data-toggle="modal" data-id=""class="open-AddDialog editAction" id="row_modal_1" onclick="edit_payment_section()" title="Edit Payment"><i class="fa fa-edit table_ico yellow_ico" ></i> </a>

			<a href="javascript:void(0);" onclick="return deletePayment();" class="deleteAction" title="Delete Payment"><i class="fa fa-close table_ico red_ico" ></i></a>

		</td>

	</tr>

</table>

<div id="vendorpage"> 

  

  <div class="custom-change-width">

    <div class="add_deletepaging col-md-100 postnRelatve">

      <?php include 'searchpaymentform.php' ; ?>

    </div>

  </div>

  <div class="container text-center">

    <div class="">

      <div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div>

      <div class="col-md-100 textAlignLeft">

        <div class="col-md-60 textAlignLeft">

          <ul class="local_breads">

            <li><a href="<?php echo site_url('payments/accounts');?>">Accounts</a></li>

            <li id="nextCrum"> <div class="slider_content_row_2" style="width:auto;">
<?php //echo $accountInfo['Type']

profitLossAmount();
?>
              <div class="slider_txtfield">

              <select style="width:1005; margin-right:0;" onchange="PaymentAccountTypeChange(this);" id="AccountTypeID" class="accountTypeSelection">

                 <option value="accountOptionIDAsset" <?php  if($accountInfo['Type'] == 'Asset'){ echo 'selected="selected"';
				 $actype = 'Asset';
				 } ?>>Asset</option>

                 <option value="accountOptionIDLiability" <?php  if($accountInfo['Type'] == 'Liability' || (isset($_GET["entityid"]) &&  $_GET["entityid"]!='' ) ){ echo 'selected="selected"';
				  $actype = 'Liability';
				 } ?> >Liability</option>

                 <option value="accountOptionIDExpenses" <?php  if($accountInfo['Type'] == 'Expenses'){ echo 'selected="selected"';
				  $actype = 'Expenses';
				 } ?>>Expenses</option>
				 
				 <option value="accountOptionIDCapital" <?php  if($accountInfo['Type'] == 'Capital'){ echo 'selected="selected"';
				  $actype = 'Capital';
				 } ?>>Equity</option>
				 
				<option value="accountOptionIDExpenses" <?php  if($accountInfo['Type'] == 'COGS'){ echo 'selected="selected"';
				  $actype = 'COGS';
				 } ?>>COGS</option>
				 
				 
              </select> </div></div>
			</li>

			<li id="nextCrum"> <div class=" accountslist slider_content_row_2" style="width:auto;">
              <div class="slider_txtfield">
			    <select name="account_id" id="accountOptionID" onchange="accountOption(this.value)" class="form-control accountOptionID accountOptionIDAsset" style="margin-right:0;">
                <?php 
				/* 
				  if(isset($_GET['AccountID'])) {
				$accountID = $_GET['AccountID'];
				}
				$accountHtml.='<option class="withclientpayment withclientselectoption" selected="selected" value="">Select Account</option>';
				 
				if(!empty($allAccounts)){
				foreach($allAccounts as $assetaccount){
				if($assetaccount["Type"]=='Asset'){
				
				
				$selectedAccount = '';
				if($assetaccount["Number"]  == $accountID) {
					$selectedAccount = 'selected="selected"';
				}
				
				 echo '<option '.$selectedAccount.' class="withclientpayment" jtype="jobCapperAccountType'.$assetaccount["ID"].'" value="'.$assetaccount["Number"].'">'.$assetaccount["Name"].' ($'.number_format(($assetaccount["balance"]!=''?$assetaccount["balance"]:'0.00'),2).')</option>';
				 }
				 }
				 }  */
				 
				 echo getAccountListTypeBalance(array('Asset'));
				 
				 ?>
              </select>
			  </div></div>
			</li>
			
			
			<li><div  class=" accountslist slider_content_row_2" style="width:auto;">
              <div class="slider_txtfield">
			 
			  <select name="account_id" id="accountOptionID" onchange="accountOption(this.value)" class="form-control accountOptionID accountOptionIDLiability" style="width:1005; margin-right:0;">

                 <?php 
				 
				/*  if(isset($_GET['AccountID'])) {
				$accountID = $_GET['AccountID'];
				}
				$accountHtml.='<option class="withclientpayment withclientselectoption" selected="selected" value="">Select Account</option>';
				 
				if(!empty($allAccounts)){
				foreach($allAccounts as $assetaccount){
				if($assetaccount["Type"]=='Liability'){
				
				$selectedAccount = '';
				if($assetaccount["Number"]  == $accountID) {
					$selectedAccount = 'selected="selected"';
				}
				
				 echo '<option '.$selectedAccount.' class="withclientpayment" jtype="jobCapperAccountType'.$assetaccount["ID"].'" value="'.$assetaccount["Number"].'">'.$assetaccount["Name"].' ($'.number_format(($assetaccount["balance"]!=''?$assetaccount["balance"]:'0.00'),2).')</option>';
				 }
				 }
				 } */
				 
				 echo getAccountListTypeBalance(array('Liability'))?>

              </select> </div></div>

			</li>

			<li><div class=" accountslist slider_content_row_2" style="width:auto;">

              <div class="slider_txtfield">
			 <select name="account_id" id="accountOptionID" onchange="accountOption(this.value)" class="form-control accountOptionID accountOptionIDExpenses" style="width:1005; margin-right:0;">
                 <?php
				 /* if(isset($_GET['AccountID'])) {
				$accountID = $_GET['AccountID'];
				}
				$accountHtml.='<option class="withclientpayment withclientselectoption" selected="selected" value="">Select Account</option>';
				 
				if(!empty($allAccounts)){
				foreach($allAccounts as $assetaccount){
				if($assetaccount["Type"]=='Expenses'){
				
				$selectedAccount = '';
				if($assetaccount["Number"]  == $accountID) {
					$selectedAccount = 'selected="selected"';
				}
				
				 echo '<option '.$selectedAccount.' class="withclientpayment" jtype="jobCapperAccountType'.$assetaccount["ID"].'" value="'.$assetaccount["Number"].'">'.$assetaccount["Name"].' ($'.number_format(($assetaccount["balance"]!=''?$assetaccount["balance"]:'0.00'),2).')</option>';
				 }
				 }
				 } */
				 
				 echo getAccountListTypeBalance(array('Expenses'))?>
              </select>

			</div></div>

			</li>
			
			<li><div class=" accountslist slider_content_row_2" style="width:auto;">
              <div class="slider_txtfield">
			 <select name="account_id" id="accountOptionID" onchange="accountOption(this.value)" class="form-control accountOptionID accountOptionIDEquity accountOptionIDCapital" style="width:1005; margin-right:0;">
                <?php
				echo getAccountListTypeBalance(array('Capital'))?>
              </select>
			</div></div>
			</li>
			
			<li><div class=" accountslist slider_content_row_2" style="width:auto;">

            <div class="slider_txtfield">
			<select name="account_id" id="accountOptionID" onchange="accountOption(this.value)" class="form-control accountOptionID accountOptionIDCOGS" style="width:1005; margin-right:0;">
            <?php
			 echo getAccountListTypeBalance(array('COGS'))?>
              </select>

			</div></div>

			</li>
			
			<?php
			if(isset($_GET["entityid"]) &&  $_GET["entityid"]!='' ){?>
			<li><div class="slider_content_row_2" style="width:auto;">
              <div class="slider_txtfield">
			<p><a class="payabletext" href="<?php echo $_SERVER["PHP_SELF"]; ?>">Charge Listing</a></p></div></div>
			</li>
			<?php } ?>
			
			
			
			<li>

              <a  href="javascript:void(0);" id="edit_account"  class="open-AddDialogAccount fa fa-edit table_ico yellow_ico" title='Edit Account' style="display:none;"> </a> </li>
				
          </ul>

        </div>

		<div class="col-md-40 textAlignRight">

		  <div  class="head-btns-grp">

		    <?php /*<a href="javascript:void(0)" onclick="accountAction('accountbase','add')" class="btn blackbtn smallbtn btn-action btn-mngnno open-AddDialogAccount">ADD ACCOUNT</a>*/?>

		    <?php if(check_privileges('Add-Payment')==true){ ?>
			<!--------updated on 1-30-2018---------->
			<a id="jobCapperPaymentDeposit" href="<?php echo base_url()?>payments/index?AccountID=<?php echo getUndepositFundsAccount()?>" class="btn greenbtn smallbtn btn-action open-AddDialog">Make Deposit</a>
			<?php 
			if( $this->input->get('entityid')!='' && $this->input->get('entity')!='' && $this->input->get('entity')!='client'){?>
			
			<!--<a href="javascript:void(0)" onclick="paymentAction('accountbase','add','balance')" class="btn greenbtn smallbtn btn-action open-AddDialog">Pay Balance</a>-->
			
			<a href="javascript:void(0)" onclick="addClientPayment('<?php echo site_url('jobpayment/add/null?param=8');?>','Pay Balance','paybalance')" class="btn greenbtn smallbtn btn-action open-AddDialog">Pay Balance</a>
			<?php } 
			//paymentAction('accountbase','add','expense')
			
		   /*  <a href="javascript:void(0)" onclick="addClientPayment('<?php echo site_url('jobpayment/add/null?param=8');?>','Add Misc Expense','miscellaneousPayment')" class="btn greenbtn smallbtn btn-action open-AddDialog" >Add Expense</a> 
		   
		   <a href="javascript:void(0)" onclick="addClientPayment('<?php echo site_url('jobpayment/add/null?param=8');?>','Add Misc Expense','miscellaneousPayment')" class="btn greenbtn smallbtn btn-action open-AddDialog">Add Expenses</a>*/?>
		   
		   <a href="javascript:void(0)" onclick="addClientPayment('<?php echo site_url('jobpayment/add/null?param=8');?>','Add Misc Expense','miscellaneousPayment')" class="btn greenbtn smallbtn btn-action open-AddDialog">Add Expense</a>
		   <!--------updated on 1-30-2018----------> 
			<a href="javascript:void(0)" onclick="addClientPayment('<?php echo site_url('jobpayment/add/null?param=9&slider=income');?>','Add Income','jobViewClientPayment')"  class="btn greenbtn smallbtn btn-action open-AddDialog">Add Money</a>

			<!--onclick="paymentAction('accountbase','add','','Income')"-->

		     
			<!-- commented on 02/06/2018 for default purpose-->
			
			<!--<a id="jobCapperPaymentPayout" href="javascript:void(0)" onclick="paymentActionPayout('accountbase','add')" class="btn greenbtn smallbtn btn-action open-AddDialog">Make Payout</a> <a id="row_modal_1" href="javascript:void(0);" onclick="paymentAccountType('trasfer_fund_data_form','Transfer Funds');" class="btn greenbtn smallbtn btn-action btn-mngnno open-AddDialogTrasferFund">Transfer Funds </a>-->
			
			<a href="javascript:void(0)" onclick="addClientPayment('<?php echo site_url('jobpayment/add/null?param=9&slider=income');?>','Add Income','jobViewClientPayment')"  class="btn greenbtn smallbtn btn-action open-AddDialog">Transfer Funds</a>

		    <?php } ?>

		  </div>

		</div>
      </div>

      <?php  include 'quicksearch.php' ?>

    </div>

    

    <div  class="col-md-100 margin-top-bottom-10">
    </div>
    <div id="ajax_content_payment">
      <?php include 'jobbaseList.php';?>
    </div>
  </div>
</div>

</div>

</div>

</div>

<div class="right_panel"> <span class="right_panel_close_trigger"></span>
  <!--<div id="loading-jobcapper-slide" style="display: block;"><span class="right_panel_close_trigger"></span>
	<h1 class="panel_title">Add Expense</h1>
  </div>-->
  <h1 class="panel_title">Add Expense</h1>
</div>

 <?php 
//include 'SlideJs.php';
?>


<div id="delContentModal" class="trades_area modal fade" role="dialog">
  <div class="modal-dialog"> 
    
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
	   <button type="button" class="close" data-dismiss="modal" style="color:red;font-size:33px">&times;</button>
        <h3>Payments</h3>
		<div id="alert_msg"> </div>
      </div>
      <div class="modal-body" >
        <table id="NoteTable" class="table zredstyle table-bordered nomar">
          <thead>
            <tr class="header">
              <th class="col-md-20">Date</th>
			  <th class="col-md-20">Check</th>
			  <th class="col-md-20">Amount</th>
            </tr>
          </thead>
          <tbody id="delContentDiv" id="delContentDiv">
          </tbody>
        </table>
      </div>
	  
	  <div class="modal-footer">
		<button type="button" data-dismiss="modal" class="btn btn-primary" id="delete">Delete</button>
		<button type="button" data-dismiss="modal" class="btn">Cancel</button>
	  </div>
	  
    </div>
  </div>
</div>

<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/payments/ajax_form_finance.js"></script>

<?php //include 'ajax_payment_form.php';?>
<?php //include 'account_form.php';?>
<?php //include 'trasfer_fund.php';?>
