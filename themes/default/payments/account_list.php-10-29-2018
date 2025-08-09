<?php 
	
	if(strstr($_SERVER["HTTP_HOST"],'192.168.5.130')){
		//include($_SERVER["DOCUMENT_ROOT"].'/jobcapper/themes/default/jobs/paymentSlideJs.php');
		
		}else{
		//include($_SERVER["DOCUMENT_ROOT"].'/themes/default/jobs/paymentSlideJs.php');
		
	}
	
	
	$showSearchForm = 0;
	if(isset($_GET['submit']) && $_GET['submit']!=""){
		$showSearchForm = true;
	}
	$showSearchFormBottom = 0;
	if(isset($_GET['submitBottom']) && $_GET['submitBottom']!=""){
		$showSearchFormBottom = true;
	}
	define('MAINPAGENAME','finance');
?>


<div id="vendorpage"> 
	<div class="container text-center">
		<div class="topOptionButton">
			<div class="col-md-50 col-xs-100 leftCornerBtn" style="">
				
				<div class="text-left page-name-btns" style="position:static;">
				<a id="row_modal_1" href="javascript:void(0);" onclick="paymentAccountType('trasfer_fund_data_form','Transfer Fund');" class="hidden-xs hidden-lg hidden-md hidden-sm btn blackbtn smallbtn btn-action open-AddDialogTrasferFund">Transfer Funds</a><a id="row_modal_1" href="<?php echo base_url()?>payments/index?AccountID=<?php echo getUndepositFundsAccount()?>" class="btn blackbtn smallbtn btn-action open-AddDialogTrasferFund">Deposit Funds</a><a href="javascript:void(0)" onclick="add_account_section('account_data_form','Add Account');" class="btn greenbtn smallbtn btn-action open-AddDialogAccount">Add Account </a> </div>
				
			</div>
			
			<div class="col-md-50 col-xs-100 rightCornerBtn" style="">
				<?php if(check_privileges('Add-Payment')==true){ 
					//paymentAction('accountbase','add','balance')
				?>
				<a href="javascript:void(0)" onclick="addClientPayment('<?php echo site_url('jobpayment/add/null?param=8');?>','Pay Balance','paybalance')" class="btn greenbtn smallbtn btn-action open-AddDialog">Pay Balance</a>
				<input type="hidden" name="payment_submit_type" id="payment_submit_type" value="<?php echo PAYMENT_ENTITY_TYPE_PAY_BAL;?>" >
				
				<!--<a href="javascript:void(0)" onclick="paymentAction('accountbase','add','expense')" class="btn greenbtn smallbtn btn-action open-AddDialog">Add Expense</a>
					paymentAction('accountbase','add','expense')
					
					
					<a href="javascript:void(0)" onclick="paymentAction('accountbase','add','expense')" class="btn greenbtn smallbtn btn-action open-AddDialog">Add Expense</a>
					
				<a href="javascript:void(0)" onclick="addClientPayment('<?php echo site_url('jobpayment/add/null?param=8');?>','Add Misc Expense','miscellaneousPayment')" class="btn greenbtn smallbtn btn-action open-AddDialog">Add Expenses</a>-->
				
				<a href="javascript:void(0)" onclick="addClientPayment('<?php echo site_url('jobpayment/add/null?param=8');?>','Add Misc Expense','miscellaneousPayment')" class="btn greenbtn smallbtn btn-action open-AddDialog">Add Expense</a>
				
				<a href="javascript:void(0)" onclick="addClientPayment('<?php echo site_url('jobpayment/add/null?param=9&slider=income');?>','Add Money','jobViewClientPayment')"  class="btn greenbtn smallbtn btn-action open-AddDialog">Add Money</a>
				<?php } ?>
			</div>
		</div>
		
		<div class="table-responsive">
			<div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div>
			<div class="clear"></div>
			<h3 class="subtitle">Select an Account</h3>
		</div>
		
		<!------------------- new mockup layout 17-july-2017----------------->
		
		<div class="balanceSheetOuter">
			<ul class="nav nav-tabs navTabs">
				<li <?php if(!$_GET["tab"]){ ?>class="active" <?php } ?>><a data-toggle="tab" href="#accounts_tab" >Balance Sheet</a></li>
				<li <?php if(isset($_GET["tab"]) && $_GET["tab"]=='charge_account'){ ?>class="active" <?php } ?>><a data-toggle="tab" href="#charges_account_tab">Charge Accounts</a></li>
				<li <?php if(isset($_GET["tab"]) && $_GET["tab"]=='profit_loss'){ ?>class="active" <?php } ?>><a href="<?php echo site_url('reports/profitLoss');?>">Profit & Loss</a></li>
				<!-- #profit_and_loss_tab-->
				<li <?php if(isset($_GET["tab"]) && $_GET["tab"]=='ledger'){ ?>class="active" <?php } ?>><a data-toggle="tab" href="#general_ledger_tab">General Ledger</a></li>
				<li <?php if(isset($_GET["tab"]) && $_GET["tab"]=='journal'){ ?>class="active" <?php } ?>><a data-toggle="tab" href="#general_journal_tab">General Journal</a></li>
				<!--<li><a data-toggle="tab" href="#income_tab" >Income</a></li>
				<li><a data-toggle="tab" href="#expense_tab" >Expenses</a></li>-->
			</ul>
			
			<div class=" tab-content">
			
			<div id="accounts_tab" class="tab-pane fade <?php if(!$_GET["tab"]){ ?>in active <?php } ?>">
			
			<h2 class="balance_sheet_title">
			<!--Added by Shakti on 05 Dec. 2017-->
			<div class="pull-left">
			<form name="site_search_form" id="site_search_form" method="get" action="<?php echo site_url('payments/export_balance_sheet');?>" >
				<div class=" col-md-6 side_srch col-xs-15"  id="export">
					<button name="export" class="double_btn greenbtn btn " type="submit" ><i class="fa fa-download" aria-hidden="true"></i></button>					
				</div>
			</form>
			</div>	
				Balance
				<span>Sheet</span>
			</h2>
			<div class=" balanceSheetTable">
				<div class="col-md-50 col-sm-50 col-xs-100">
					<div class="row">
						<div class="balance_sheet_row_th">
							<div class="col-md-60 col-xs-60">Account</div>
							<div class="col-md-40 col-xs-40 balance_label">Balance</div>
						</div>
						<div class="balance_sheet_row_td">
							<h2>Assets</h2>
							<?php //pr($accountRecords); die; ?>
							<?php echo getAccountCategoryList($accountRecords,'Asset','Total Assets:');?>
							
						</div>
					</div>
				</div>
				<div class="col-md-50 col-sm-50 col-xs-100">
					<div class="row">
						<div class="balance_sheet_row_th">
							<div class="col-md-60 col-xs-60">Account</div>
							<div class="col-md-40 col-xs-40 balance_label">Balance</div>
						</div>
						<div class="balance_sheet_row_td">
							<h2 class="color_maroon">Liabilites</h2>
							
							<?php 
							
						//	pr($accountRecords);
							$liabilities_equity = 0;
							if(!empty($accountRecords)){
							foreach($accountRecords as $account){
							if($account["Type"]=="Liability" or $account["Type"]=="Capital"){
							//pr($account);
							$liabilities_equity +=  $account["Balance"];
							}
							}
							
							}
							//pr($accountRecords);
							echo getAccountCategoryList($accountRecords,'Liability','Total Liabilites:');?>
							
						</div>
						
						<div class="balance_sheet_row_td">
							<h2 class="color_yellow">Equity</h2>
							<?php echo getAccountCategoryList($accountRecords,'Capital','Total Equity:');?>
							
							<div class="totalValueAssets grandTotalAssets">
								<div class="col-md-60 col-xs-60"><span class="totalAmountValueTitle">Total Liabilities and Equity:</span></div>
								<div class="col-md-40 col-xs-40"><span class="totalAmountValue">$ <?php echo number_format($liabilities_equity+profitLossAmount('account_list'),2,".",",");?></span></div>
							</div>
							
						</div>
						
						
					</div>
				</div>
			</div>
			
			</div>
			
			<div id="charges_account_tab" class="tab-pane fade <?php if(isset($_GET["tab"]) && $_GET["tab"]=='charge_account'){ ?>in active <?php } ?>">
			<?php
			include('charge_account_listing.php');
			?>
			</div>
			
			<div id="profit_and_loss_tab" class="tab-pane fade <?php if(isset($_GET["tab"]) && $_GET["tab"]=='profit_loss'){ ?>in active <?php } ?>">
			<?php
			include('profit_and_loss.php');
			?>
			</div>
			
			<div id="general_ledger_tab" class="tab-pane fade <?php if(isset($_GET["tab"]) && $_GET["tab"]=='ledger'){ ?>in active <?php } ?>">
			<?php
			include('general_ledger.php');
			?>
			</div>
			
			<div id="general_journal_tab" class="tab-pane fade <?php if(isset($_GET["tab"]) && $_GET["tab"]=='journal'){ ?>in active <?php } ?>">
			<?php
			include('general_journal.php');
			?>
			</div>
			
			
			<div id="income_tab" class="tab-pane fade"></div>
			<div id="expense_tab" class="tab-pane fade"></div>
			
			</div>
		</div>
		
		<!--------------------- new mockup layout ends------------------>
		
		
	</div>
</div>
</div>
</div>
</div>
<div class="right_panel"> <span class="right_panel_close_trigger"></span>
	<h1 class="panel_title">Add Payment</h1>
	
</div>

<?php //include 'ajax_payment_form.php';?>

<?php //include 'account_form.php';?>
<?php //include 'trasfer_fund.php';?>
<?php include 'account_form.php';?>