<?php 

$showSearchForm = 0;

if(isset($_GET['submit']) && $_GET['submit']!=""){

	$showSearchForm = true;

}

$showSearchFormBottom = 0;

if(isset($_GET['submitBottom']) && $_GET['submitBottom']!=""){

	$showSearchFormBottom = true;

}

?>

<script src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.js"></script>



<script type="text/javascript">

	var PAYMENT_TYPE_CHECK='<?php echo PAYMENT_TYPE_CHECK;?>';

	var PAYMENT_CATEGORY_ACCOUNT_RECEIVABLE_ID='<?php echo PAYMENT_CATEGORY_ACCOUNT_RECEIVABLE_ID;?>';

	var JS_SITE_THEME='<?php echo SITE_THEME;?>';

	var PAYMENT_ENTITY_ID_ACCOUNT='<?php echo PAYMENT_ENTITY_ID_ACCOUNT;?>';

	var GLOBALACCOUNTID='<?php echo $this->input->get('AccountID')?>';

	var addtodeposit = 'addtodeposit';

	var addtopayout='addtopayout';

	var showSearchBottom = '<?php echo $showSearchFormBottom;?>';

	var UndepositedID =  '<?php echo  $UndepositedID;?>';

	var Ispayout='<?php echo $this->input->get('payout')?>';

	$(".doAction option[value=" + addtodeposit + "]").hide();

	$(".doAction option[value=" + addtopayout + "]").hide();

	var totalPayoutAmountSubmission=0;

	var current_url='<?php echo current_url()?>';

	var showSearch='<?php echo $showSearch;?>';

	var perPage='<?php echo $this->input->get('per_page')?>';

	var PageLimit='<?php echo $this->session->userdata('pagelimit')?>';

</script>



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

              <div class="slider_txtfield">

              <select style="width:1005; margin-right:0;" onchange="PaymentAccountTypeChange(this);" class="accountTypeSelection">

                 <option value="accountOptionIDAsset">Asset</option>

                 <option value="accountOptionIDLiability">Liability</option>

                 <option value="accountOptionIDExpenses">Expenses</option>

              </select> </div></div>

			</li>

			<li id="nextCrum"> <div class="slider_content_row_2" style="width:auto;">

              <div class="slider_txtfield">

              <select name="account_id" id="accountOptionID" onchange="accountOption(this.value)" class="form-control accountOptionID accountOptionIDAsset" style="margin-right:0;">

                 <?php echo getAccountListTypeBalance(array('Asset'))?>

              </select> </div></div>

			</li>

			<li><div class="slider_content_row_2" style="width:auto;">

              <div class="slider_txtfield">

			  <select name="account_id" id="accountOptionID" onchange="accountOption(this.value)" class="form-control accountOptionID accountOptionIDLiability" style="width:1005; margin-right:0;">

                 <?php echo getAccountListTypeBalance(array('Liability'))?>

              </select> </div></div>

			</li>

			<li><div class="slider_content_row_2" style="width:auto;">

              <div class="slider_txtfield">

			  <select name="account_id" id="accountOptionID" onchange="accountOption(this.value)" class="form-control accountOptionID accountOptionIDExpenses" style="width:1005; margin-right:0;">

                 <?php echo getAccountListTypeBalance(array('Expenses'))?>

              </select>

			</div></div>

			</li>

			<li>

              <a  href="javascript:void(0);" id="edit_account"  class="open-AddDialogAccount fa fa-edit table_ico yellow_ico" title='Edit Account' style="display:none;"> </a> </li>

          </ul>

        </div>

		<div class="col-md-40 textAlignRight">

		  <div  class="head-btns-grp">

		    <?php /*<a href="javascript:void(0)" onclick="accountAction('accountbase','add')" class="btn blackbtn smallbtn btn-action btn-mngnno open-AddDialogAccount">ADD ACCOUNT</a>*/?>

		    <?php if(check_privileges('Add-Payment')==true){ ?>
			<!--
		    <a href="javascript:void(0)" onclick="paymentAction('accountbase','add')" class="btn greenbtn smallbtn btn-action open-AddDialog">Add Expense</a>
			<a id="jobCapperPaymentIncome" href="javascript:void(0)" onclick="paymentAction('accountbase','add','','Income')" class="btn greenbtn smallbtn btn-action open-AddDialog">Add Income</a>

		 

		    <a id="jobCapperPaymentDeposit" href="< ?php echo base_url()?>payments/index?AccountID=< ?php echo getUndepositFundsAccount()?>" class="btn greenbtn smallbtn btn-action open-AddDialog">Make Deposit</a> 

			<a id="jobCapperPaymentPayout" href="javascript:void(0)" onclick="paymentActionPayout('accountbase','add')" class="btn greenbtn smallbtn btn-action open-AddDialog">Make Payout</a> <a id="row_modal_1" href="javascript:void(0);" onclick="paymentAccountType('trasfer_fund_data_form','Transfer Funds');" class="btn greenbtn smallbtn btn-action btn-mngnno open-AddDialogTrasferFund">Transfer Funds </a>
			-->
		    <?php } ?>

		  </div>

		</div>


      </div>

      <?php  include 'quicksearch.php' ?>

    </div>

    

    <div  class="col-md-100 margin-top-bottom-10">

    </div>

    <div id="ajax_content_payment">

      <?php include 'splitpaymentlist.php';?>

    </div>

  </div>

</div>

</div>

</div>

</div>

<div class="right_panel"> <span class="right_panel_close_trigger"></span>

  <div id="loading-jobcapper-slide" style="display: block;"><span class="right_panel_close_trigger"></span>
  <h1 class="panel_title">Add Expense</h1>
  </div>

  <h1 class="panel_title">Add Expense</h1>

  <?php include 'ajax_payment_form_slide.php';

	include 'SlideJs.php';

  ?>

</div>

<script src="<?php echo SITE_THEME;?>default/assets/js/payments/ajax_form_slide_split.js"></script>

<?php //include 'ajax_payment_form.php';?>

<?php include 'account_form.php';?>

<?php include 'trasfer_fund.php';?>



