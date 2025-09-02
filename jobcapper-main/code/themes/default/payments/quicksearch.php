

<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.css">





<!--filter Job Status-->
<div class="clear"></div>


<div class="row top-margin">



<form name="search" id="search" method="get" action="">
	
    <div class="col-sm-12">
		<input type="button" name="SearchFormShow" id="SearchFormShow" value="Advanced Search" class="btn redbtn btn-action">
	</div>
	
	<div class="col-sm-15">
		<div class="slider_content_row_2">

              <div class="slider_txtfield">

		    <select name="doAction" class="form-control doAction">

		      <option value="">Select Action</option>

		      <option value="TransferFund">Transfer Fund</option>

		      <?php if(check_privileges('delete-payment')==true){ ?>

		      <option value="DeletePayment">Delete Payment</option>

			  <?php } ?>

				<!--<option value="addtodeposit" class="jobCapperAddDeposit">Add To Deposit</option>-->

		      <option value="addtopayout" class="jobCapperAddPayout">Add To Payout</option>

		      

		    </select></div>
    	</div>
	</div>
	<div class="col-sm-7 text-left">
	
	
		<a href="<?php echo base_url('payments/export_payments/'.$_GET['AccountID'].''); ?>" class="btn greenbtn" >Export</a>
	</div>
	<div class="display_paging"><?php //echo "Displaying $paging_result_start - $paging_result_end of $paging_result_total";?></div>
	<div class="pagination-custom"><?php //echo $paginglinks;?></div>
	<?php //echo paginationDropdown();?>
  </form>
</div>
