<?php 

/*  
	@Developer: Ahan
	@Method: from account_list.php
	@Params: 
	@Creation Date: 1/31/2019
	@Description: worked on invoice/estimant report.
*/

/*  
	@Developer: Ahan
	@Method: from account_list.php
	@Params: 
	@Creation Date: 2/1/2019
	@Description: worked on invoice/estimant report date filters.
*/
	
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
<!-- 
	@Developer: Ahan
	@Method: from customjs.php
	@Params: load_Jobs_By_InvoiceEstimant
	@Creation Date: 2/1/2018
	@Description: add div for dynamic model
-->
<div class="modal fade payment_slider_form_div" id="load_Jobs_By_InvoiceEstimant" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
<div id="vendorpage">
  <div class="container text-center">
    <div class="topOptionButton">
      <div class="col-md-50 col-xs-100 leftCornerBtn" style="">
        <div class="text-left page-name-btns" style="position:static;"> <a id="row_modal_1" href="javascript:void(0);" onclick="paymentAccountType('trasfer_fund_data_form','Transfer Fund');" class="hidden-xs hidden-lg hidden-md hidden-sm btn blackbtn smallbtn btn-action open-AddDialogTrasferFund">Transfer Funds</a><a id="row_modal_1" href="<?php echo base_url()?>payments/index?AccountID=<?php echo getUndepositFundsAccount()?>" class="btn blackbtn smallbtn btn-action open-AddDialogTrasferFund">Deposit Funds</a><a href="javascript:void(0)" onclick="add_account_section('account_data_form','Add Account');" class="btn greenbtn smallbtn btn-action open-AddDialogAccount">Add Account </a> </div>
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
        
        <a href="javascript:void(0)" onclick="addClientPayment('<?php echo site_url('jobpayment/add/null?param=8');?>','Add Misc Expense','miscellaneousPayment')" class="btn greenbtn smallbtn btn-action open-AddDialog">Add Expense</a> <a href="javascript:void(0)" onclick="addClientPayment('<?php echo site_url('jobpayment/add/null?param=9&slider=income');?>','Add Money','jobViewClientPayment')"  class="btn greenbtn smallbtn btn-action open-AddDialog">Add Money</a>
        <?php } ?>
      </div>
    </div>
    <div class="table-responsive">
      <div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div>
      <div class="clear"></div>
      <h3 class="subtitle">Select an Account</h3>
    </div>
    
    <!------------------- new mockup layout 17-july-2017----------------->
    
    <div class="balanceSheetOuter accountlist">
      <ul class="nav nav-tabs navTabs">
        <li <?php if(!$_GET["tab"]){ ?>class="active" <?php } ?>><a data-toggle="tab" href="#accounts_tab" >Balance Sheet</a></li>
        <li <?php if(isset($_GET["tab"]) && $_GET["tab"]=='charge_account'){ ?>class="active" <?php } ?>><a data-toggle="tab" href="#charges_account_tab">Charge Accounts</a></li>
        <li <?php if(isset($_GET["tab"]) && $_GET["tab"]=='invoice'){ ?>class="active" <?php } ?>><a data-toggle="tab" href="#invoice_tab">Invoices</a></li>
		<li <?php if(isset($_GET["tab"]) && $_GET["tab"]=='estimant'){ ?>class="active" <?php } ?>><a data-toggle="tab" href="#estimants_tab">Estimantes</a></li>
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
            Balance <span>Sheet</span> </h2>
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
                  <?php echo getAccountCategoryList($accountRecords,'Asset','Total Assets:');?> </div>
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
		
		<!--
			@Developer: Ahan
			@Method: from account_list.php
			@Params: 
			@Creation Date: 1/25/2019
			@Description: Html for Invoice/Estimants Report
		-->
		
        <div id="invoice_tab" class="tab-pane fade <?php if(isset($_GET["tab"]) && $_GET["tab"]=='invoice'){ ?>in active <?php } ?>">
		<!--
			@Developer: Ahan
			@Method: from account_list.php
			@Params: 
			@Creation Date: 1/25/2019
			@Description: Invoice Report Header
		-->
          <div class="pager_white full-row">
            <div class="centered_hd">
              <h1>Invoices </h1>
              <h1 class="company_name">Prepared ON  <?php echo date('m/d/Y') ?> </h1>
              <h3 class="company_name"> <strong>Report for  : <?php echo date('M Y', strtotime($report_from)) ?> <br/>
                - <?php echo date('M Y', strtotime($report_to)) ?> </strong> </h3>
            </div>
            <div class="full-row form-custom-row form-inline">
				<form>
				<div class="seprator-mobile">
					<label class="">Commission: </label>
					<div class="slider_content_row_2 datepicker_field_account">
						<div class="slider_txtfield">
							<input type="text" class="datepicker_field_input" autocomplete="off" value="<?php echo $report_from;?>" name="report_from"/>
						</div>
					</div>		
				</div>
				<div class="seprator-mobile">
					<label class="">Through: </label>
					<div class="slider_content_row_2 datepicker_field_account">
						<div class="slider_txtfield">
							<input type="text" class="datepicker_field_input" autocomplete="off" value="<?php echo $report_to;?>" name="report_to"/>
						</div>
					</div>
				</div>
				<input type="hidden" name="tab" value="invoice">
                <div class="seprator-mobile unpaid_invoice_btn"><button class="greenbtn btn " type="submit">Search</button></div>
                <div class="seprator-mobile unpaid_invoice_btn"><button class="greenbtn btn " type="button" onclick="getJobs('new','','','<?php echo $this->config->item("invoice"); ?>')">Add Invoice</button></div>
				</form>
            </div>
			<!--
				@Developer: Ahan
				@Method: from account_list.php
				@Params: 
				@Creation Date: 1/25/2019
				@Description: Invoice Report body
			-->
			<h3 class="invoice-subheading"> Unpaid Invoices </h3>
			
            <div class="text-left table-container-outer full-row unpaid-invoice">
			  <!-- <div class="row people-list-row heading-row job_row_list_first text-left visible-sm show-mobile">
                <div class="col-md-100"> Invoice  Details</div>
              </div>-->
			  
			  
              <div class="row people-list-row  heading-row job_row_list_first text-left">
                <div class="col-md-10 col-xs-20"> Date </div>
                <div class="col-md-15 col-xs-30"> Billed To </div>
                <div class="col-md-20 col-xs-50">Email </div>
                <div class="col-md-10 col-xs-20"> Invoice # </div>
                <div class="col-md-15 col-xs-30"> Amount </div>
				  <div class="col-md-15 col-xs-20"> Due Amt.</div>
                <div class="col-md-15 text-center col-xs-30"> Action </div>
              </div>
              

			<?php 
				if(!empty($all_invoices)){										
					foreach($all_invoices as $invoice) { 
					
						if(!empty($invoice['DepositAmount'])){
							continue;
						}
					
			?>
			
				<div class="row people-list-row job_row_list colume-space">
					<div class="col-md-10 col-xs-20 border-bottom"> <?php echo date($this->config->item('sitedatedbslash') , strtotime($invoice['Date'])); ?> </div>
					<div class="col-md-15 col-xs-30 border-bottom"> <?php echo !empty($invoice['Name'])?$invoice['Name']:(!empty($invoice['ClientName'])?$invoice['ClientName']:$invoice['VendorName']); ?>  </div>
					<div class="col-md-20 col-xs-50 border-bottom"><?php echo !empty($invoice['Email'])?$invoice['Email']:'-'; ?> </div>
					<div class="col-md-10 col-xs-20">#<?php echo $invoice['InvoiceNumber']; ?> </div>
					<div class="col-md-15 col-xs-30"> $<?php echo number_format(($invoice['Amount'] + $invoice['Tax'] - $invoice['Discount']),2); ?> </div>
					<div class="col-md-15 col-xs-20"> $<?php echo number_format(($invoice['Amount'] + $invoice['Tax'] - $invoice['Discount'])-$invoice['DepositAmount'],2); ?> </div>
					<div class="col-md-15 col-xs-30 text-center  "> 
					<?php $jobBaseID = !empty($invoice['JobBaseID'])?$invoice['JobBaseID']:'0'; ?>
						<a href="javascript:void(0);" title="Add Client Payment" onclick="setBuffInvoicePaymentReload(); addClientPayment('<?php echo site_url('jobpayment/add/'.$invoice['JobBaseID'].'?param='.ROLE_CLIENT);?>','Add Client Payment','jobViewClientPayment', '<?php echo $invoice['InvoiceNumber']; ?>', '<?php echo $invoice['Amount']; ?>')" class="table_ico green_ico fa fa-dollar addAction"></a>
						
						<a target="_blank" class="" title="Edit Invoice" href="<?php echo site_url('edit-invoice/'.$jobBaseID.'/'.$invoice['ID']);?>" >
							<span class="fa fa-edit table_ico yellow_ico"></span>
						</a>
						
						<a class="" title="Delete Invoice" onclick="return confirm('Are you sure you want to delete this invoice.');" href="<?php echo site_url('delete-invoice/'.$jobBaseID.'/'.$invoice['ID']);?>" >							
							<span class="fa fa-close table_ico red_ico"></span>
						</a>
						
						<a target="_blank" class="" title="Create Replica" href="<?php echo site_url('create-invoice/'.$jobBaseID.'/'.$invoice['ID']);?>" >
							<span class="fa fa-copy table_ico green_ico"></span>
						</a>
						
					</div>
				</div>			
				
			<?php }
				}else{ ?>
					<div class="view_job_role_row text-center">
						<div class="col-xs-100 col-md-100">No Data Found!</div>
					</div>
			<?php } ?>	
			  
            </div>
         
			<h3 class="invoice-subheading"> Paid Invoices </h3>
			
            <div class="text-left table-container-outer full-row unpaid-invoice">
			  <!-- <div class="row people-list-row heading-row job_row_list_first text-left visible-sm show-mobile">
                <div class="col-md-100"> Invoice  Details</div>
              </div>-->
			  
			  
              <div class="row people-list-row  heading-row job_row_list_first text-left">
                <div class="col-md-10 col-xs-20"> Date </div>
                <div class="col-md-15 col-xs-30"> Billed To </div>
                <div class="col-md-20 col-xs-50">Email </div>
                <div class="col-md-10 col-xs-20"> Invoice # </div>
                <div class="col-md-15 col-xs-30"> Amount </div>
				  <div class="col-md-15 col-xs-20"> Due Amt.</div>
                <div class="col-md-15 text-center col-xs-30"> Action </div>
              </div>
			  
			  
				<?php 
				if(!empty($all_invoices)){										
					foreach($all_invoices as $invoice) { 
					
						if(empty($invoice['DepositAmount'])){
							continue;
						}
					
				?>
			
				<div class="row people-list-row job_row_list colume-space">
					<div class="col-md-10 col-xs-20 border-bottom"> <?php echo date($this->config->item('sitedatedbslash') , strtotime($invoice['Date'])); ?> </div>
					<div class="col-md-15 col-xs-30 border-bottom"> <?php echo !empty($invoice['Name'])?$invoice['Name']:(!empty($invoice['ClientName'])?$invoice['ClientName']:$invoice['VendorName']); ?>  </div>
					<div class="col-md-20 col-xs-50 border-bottom"><?php echo !empty($invoice['Email'])?$invoice['Email']:'-'; ?> </div>
					<div class="col-md-10 col-xs-20">#<?php echo $invoice['InvoiceNumber']; ?> </div>
					<div class="col-md-15 col-xs-30"> $<?php echo number_format(($invoice['Amount'] + $invoice['Tax'] - $invoice['Discount']),2); ?> </div>
					<div class="col-md-15 col-xs-20"> $<?php echo number_format(($invoice['Amount'] + $invoice['Tax'] - $invoice['Discount'])-$invoice['DepositAmount'],2); ?> </div>
					<div class="col-md-15 col-xs-30 text-center  "> 
					
						<a href="javascript:void(0);" title="Add Client Payment" onclick="setBuffInvoicePaymentReload(); addClientPayment('<?php echo site_url('jobpayment/add/'.$invoice['JobBaseID'].'?param='.ROLE_CLIENT);?>','Add Client Payment','jobViewClientPayment', '<?php echo $invoice['InvoiceNumber']; ?>', '<?php echo $invoice['Amount']; ?>')" class="table_ico green_ico fa fa-dollar addAction"></a>
						
						<a target="_blank" class="" title="Edit Invoice" href="<?php echo site_url('edit-invoice/'.$invoice['JobBaseID'].'/'.$invoice['ID']);?>" >
							<span class="fa fa-edit table_ico yellow_ico"></span>
						</a>
						
						<a class="" title="Delete Invoice" onclick="return confirm('Are you sure you want to delete this invoice.');" href="<?php echo site_url('delete-invoice/'.$invoice['JobBaseID'].'/'.$invoice['ID']);?>" >							
							<span class="fa fa-close table_ico red_ico"></span>
						</a>
						
						<a target="_blank" class="" title="Create Replica" href="<?php echo site_url('create-invoice/'.$invoice['JobBaseID'].'/'.$invoice['ID']);?>" >
							<span class="fa fa-copy table_ico green_ico"></span>
						</a>
						
					</div>
				</div>			
				
			<?php }
				}else{ ?>
					<div class="view_job_role_row text-center">
						<div class="col-xs-100 col-md-100">No Data Found!</div>
					</div>
			<?php } ?>			  
			  
            </div>
         

		 </div>
        </div>
		<div id="estimants_tab" class="tab-pane fade <?php if(isset($_GET["tab"]) && $_GET["tab"]=='estimant'){ ?>in active <?php } ?>">
          <div class="pager_white full-row">
			<!--
				@Developer: Ahan
				@Method: from account_list.php
				@Params: 
				@Creation Date: 1/25/2019
				@Description: Estimants Report header
			-->
            <div class="centered_hd">
              <h1>Estimantes </h1>
              <h1 class="company_name">Prepared ON  <?php echo date('m/d/Y') ?> </h1>
              <h3 class="company_name"> <strong>Report for  : <?php echo date('M Y', strtotime($report_from)) ?> <br/>
                - <?php echo date('M Y', strtotime($report_to)) ?> </strong> </h3>
            </div>
            <div class="full-row form-custom-row form-inline">
				<form>
				<div class="seprator-mobile">
					<label class="">Commission: </label>
					<div class="slider_content_row_2 datepicker_field_account">
						<div class="slider_txtfield">
							<input type="text" class="datepicker_field_input" autocomplete="off" value="<?php echo $report_from;?>" name="report_from"/>
						</div>
					</div>		
				</div>
				<div class="seprator-mobile">
					<label class="">Through: </label>
					<div class="slider_content_row_2 datepicker_field_account">
						<div class="slider_txtfield">
							<input type="text" class="datepicker_field_input" autocomplete="off" value="<?php echo $report_to;?>" name="report_to"/>
						</div>
					</div>
				</div>
				<input type="hidden" name="tab" value="estimant">
                <div class="seprator-mobile unpaid_invoice_btn"><button class="greenbtn btn " type="submit">Search</button></div>
				<div class="seprator-mobile unpaid_invoice_btn"><button class="greenbtn btn " type="button" onclick="getJobs('new','','','<?php echo $this->config->item("estimant"); ?>')">Add Estimate</button></div>
				</form>
            </div>
			<!--
				@Developer: Ahan
				@Method: from account_list.php
				@Params: 
				@Creation Date: 1/25/2019
				@Description: Estimants Report body
			-->
			<div class="text-left table-container-outer full-row unpaid-invoice">
			  <!-- <div class="row people-list-row heading-row job_row_list_first text-left visible-sm show-mobile">
                <div class="col-md-100"> Invoice  Details</div>
              </div>-->
			  
			  
              <div class="row people-list-row  heading-row job_row_list_first text-left">
                <div class="col-md-10 col-xs-20"> Date </div>
                <div class="col-md-15 col-xs-30"> Billed To </div>
                <div class="col-md-20 col-xs-50">Email </div>
                <div class="col-md-10 col-xs-20"> Invoice # </div>
                <div class="col-md-15 col-xs-30"> Amount </div>
                <div class="col-md-15 text-right col-xs-50"> Action </div>
              </div>
			  
			  
              <?php 
				if(!empty($all_estimants)){										
					foreach($all_estimants as $invoice) { 				
						
					
				?>
			
				<div class="row people-list-row job_row_list colume-space">
					<div class="col-md-10 col-xs-20 border-bottom"> <?php echo date($this->config->item('sitedatedbslash') , strtotime($invoice['Date'])); ?> </div>
					<div class="col-md-15 col-xs-30 border-bottom"> <?php echo !empty($invoice['Name'])?$invoice['Name']:(!empty($invoice['ClientName'])?$invoice['ClientName']:$invoice['VendorName']); ?>  </div>
					<div class="col-md-20 col-xs-50 border-bottom"><?php echo !empty($invoice['Email'])?$invoice['Email']:'-'; ?> </div>
					<div class="col-md-10 col-xs-20">#<?php echo $invoice['InvoiceNumber']; ?> </div>
					<div class="col-md-15 col-xs-30"> $<?php echo number_format(($invoice['Amount'] + $invoice['Tax'] - $invoice['Discount']),2); ?> </div>
					
					<div class="col-md-15 col-xs-50 text-right"> 
					
						<!--<a href="javascript:void(0);" title="Add Client Payment" onclick="setBuffInvoicePaymentReload(); addClientPayment('<?php echo site_url('jobpayment/add/'.$invoice['JobBaseID'].'?param='.ROLE_CLIENT);?>','Add Client Payment','jobViewClientPayment', '<?php echo $invoice['InvoiceNumber']; ?>', '<?php echo $invoice['Amount']; ?>')" class="table_ico green_ico fa fa-dollar addAction"></a>-->
						
						<a target="_blank" class="" title="Edit Invoice" href="<?php echo site_url('edit-invoice/'.$invoice['JobBaseID'].'/'.$invoice['ID']."?type=estimant");?>" >
							<span class="fa fa-edit table_ico yellow_ico"></span>
						</a>
						
						<a class="" title="Delete Invoice" onclick="return confirm('Are you sure you want to delete this invoice.');" href="<?php echo site_url('delete-invoice/'.$invoice['JobBaseID'].'/'.$invoice['ID']);?>" >							
							<span class="fa fa-close table_ico red_ico"></span>
						</a>
						
						<a target="_blank" class="" title="Create Replica" href="<?php echo site_url('create-invoice/'.$invoice['JobBaseID'].'/'.$invoice['ID']."?type=estimant");?>" >
							<span class="fa fa-copy table_ico green_ico"></span>
						</a>
						
					</div>
				</div>			
				
			<?php }
				}else{ ?>
					<div class="view_job_role_row text-center">
						<div class="col-xs-100 col-md-100">No Data Found!</div>
					</div>
			<?php } ?>			  
			  
            </div>

		 </div>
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
