


	<h2 class="balance_sheet_title">
		<!--Added by Shakti on 06 Dec. 2017-->		
		<div class="pull-left">			
			<form name="site_search_form" id="site_search_form" method="post" action="<?php echo site_url('payments/accounts/tab4?'.$_SERVER["QUERY_STRING"]);?>" >				
				<div class=" col-md-6 side_srch col-xs-15"  id="export">					
					<button name="export" class="double_btn greenbtn btn " type="submit" ><i class="fa fa-download" aria-hidden="true"></i></button>								
				</div>
			</form>		
		</div>

		General

		<span>Ledger</span>

	</h2>

	<div class="finance_page chart_row_finance">  		

	

	<h3 class="company_name">Prepared On:<?php echo date('m/d/Y');?></h3>

    

	 <div class="filters_outer">

                    <div class="row">

                        <div class="col-sm-35">

						<form method="get" action="<?php echo base_url()?>payments/accounts">

                            <div class="form-control-inline">

                                <div class="slider_content_row_2 datepicker_field_account">

                                    <div class="slider_txtfield">

                                        <input type="text" class="datepicker_field_input" value="<?php echo $report_from;?>" name="report_from"/>

                                    </div>

                                </div>

                            </div>

                            <div class="form-control-inline">

                                <div class="slider_content_row_2 datepicker_field_account">

                                    <div class="slider_txtfield">

										<input type="text" class="datepicker_field_input" value="<?php echo $report_to;?>" name="report_to"/>

                                        <input type="hidden" value="<?php echo $report_from;?>" id="postedDate" name="client"/>

                                    </div>

                                </div>

                            </div>

                            <div class="form-control-inline">

                                <input type="submit" id="submitReport" class="btn redbtn btn-action" value="Search">

                            </div>

							<input type="hidden" name="tab" value="ledger" >

							</form>

							

                        </div>

						  <div class="col-md-31">

                            <div class="statement_txt">

								<span>Report for:</span>

								<span id="datepickerStartDate"><?php echo date("F",strtotime($report_from))?> <?php echo date("Y",strtotime($report_from))?></span> - <span id="datepickerEndDate"><?php echo date("F",strtotime($report_to))?> <?php echo date("Y",strtotime($report_to))?></span>

							</div>

                        </div>

                        </div>

                      

                    </div>

                </div>

                

							

	<div class=" balanceSheetTable">

	<div class=" tab-content newchartTab">

	<?php

	if(!empty($ledgerdata)){

	foreach($ledgerdata as $key=>$data){


	//pr($data);

	if(!empty($data["Account"]) && !empty($data['Balance'])){
		
	$amount_balance = $data["Balance"];

	$native_balance = $data["native_balance"];

	?>

	

	<div class="col-md-80 ledger_account_heading"><div class="align-left text-left"><a class="ledger_account_heading" href="<?php echo site_url('payments/index?AccountID='.$data["AccountID"].'&SS_finance_start_date='.$report_from.'&SS_finance_end_date='.$report_to);?>"><?php echo $data["Name"];?></a> 

	

	<a href="javascript:void(0);" id="edit_account" class="open-AddDialogAccount fa fa-edit table_ico yellow_ico" title="Edit Account" style="" onclick="edit_account_section('<?php echo $data["AccountID"];?>')"> </a>

	

	</div></div>

	<div class="col-md-20 ledger_account_heading "><div class="align-right text-right">$<?php echo number_format($native_balance,2,".",",");?></div></div>

	<div class="balance_sheet_row_th  ">

        <div class="col-sm-15 ">Date</div>

        <div class="col-sm-25">Account</div>

        <div class="col-sm-15">Debit</div>

        <div class="col-sm-15">Credit</div>

        <div class="col-sm-11">Amount</div>

        <div class="col-sm-11">Balance</div>

        <div class="col-sm-8">Action</div>

	

	</div>	

	<?php

	

	$accountrow = 0;

	foreach($data["Account"] as $ledger){

	//pr($ledger);

	$accountrow++;

	/**
	* Edited by Shakti on 13 Dec. 2017.
	*/

	?>

	<div class="row journal_entries <?php if(count($data["Account"])==$accountrow){  echo 'ledger_separate_entry last-record-'.explode(".", $data["AccountID"])[0]."-".explode(".", $data["AccountID"])[1]; } ?>">

        <div class="col-sm-15 text-left"><a class="account_text" href="<?php echo site_url('payments/index?AccountID='.$data["AccountID"].'&SS_finance_start_date='.$report_from.'&SS_finance_end_date='.$report_to.'&recid='.$ledger["PaymentID"]);?>"><?php echo date("m/d/Y",strtotime($ledger["Date"]));?></a></div>

        <div class="col-sm-25 text-left"><a class="account_text" href="<?php echo site_url('payments/index?AccountID='.$data["AccountID"].'&SS_finance_start_date='.$report_from.'&SS_finance_end_date='.$report_to.'&recid='.$ledger["PaymentID"]);?>"><?php echo $ledger["Debitname"]//.'('.$ledger["Debit"].')';?></a></div>

		<?php

		if($ledger["Amount"]<0){

		?>

		<div class="col-sm-15 "></div>

        <div class="col-sm-15 text-right"><a class="account_text" href="<?php echo site_url('payments/index?AccountID='.$data["AccountID"].'&SS_finance_start_date='.$report_from.'&SS_finance_end_date='.$report_to.'&recid='.$ledger["PaymentID"]);?>">$<?php echo number_format(abs($ledger["Amount"]),2,".",",");?></a></div>

		

		<?php

		}else{

		?>

		<div class="col-sm-15  text-right"><a class="account_text" href="<?php echo site_url('payments/index?AccountID='.$data["AccountID"].'&SS_finance_start_date='.$report_from.'&SS_finance_end_date='.$report_to.'&recid='.$ledger["PaymentID"]);?>">$<?php echo number_format(abs($ledger["Amount"]),2,".",",");?></a></div>

        <div class="col-sm-15 "></div>

		<?php

		}

       ?>

		<div class="col-sm-11  text-right"><a class="account_text" href="<?php echo site_url('payments/index?AccountID='.$data["AccountID"].'&SS_finance_start_date='.$report_from.'&SS_finance_end_date='.$report_to.'&recid='.$ledger["PaymentID"]);?>">$<?php echo number_format($ledger["Amount"],2,".",",");?></a></div>

		

		<div class="col-sm-11 text-right"><a class="account_text" href="<?php echo site_url('payments/index?AccountID='.$data["AccountID"].'&SS_finance_start_date='.$report_from.'&SS_finance_end_date='.$report_to.'&recid='.$ledger["PaymentID"]);?>">$<?php echo number_format($amount_balance, 2, ".", ",");?></a></div>

		

		<div class="col-sm-8 ">

		<a href="javascript:void(0)" data-target="#ajax_payment_form" data-toggle="modal" data-id="<?php echo $ledger["PaymentID"];?>" class="open-AddDialog editAction" id="row_modal_1" onclick="editClientPayment('<?php echo site_url('jobpayment/edit/'.$ledger["PaymentID"].'?from=viewjob&param=8');?>','Misc','miscellaneousPayment', '<?php echo $ledger["PaymentID"];?>',this)" title="Edit Payment"><i class="fa fa-edit table_ico yellow_ico"></i> </a> &nbsp;  

		<?php

		$ptype = '';

		if($ledger['ExpenseParentID']!=''){

			$ptype = 'split_check';

		}

		if($ledger['ParentID']!=''){

			$ptype = 'deposit';

		}

		if($ledger['ExpenseParentID']!='' && $ledger['ParentID']!=''){

			$ptype = 'split_deposit';

		}

		$companyId = $this->session->userdata('CompanyID');

		$firstAcc = getfirstPaymentAccountLedger($ledger["Debit"], $companyId);

		if($firstAcc->ID !== $ledger['PaymentID']){

			$deleteLink=base_url()."payments/delete/".$ledger['PaymentID'];

			$delonclick="onclick='return deletePayment(`".$deleteLink."`,`".$ledger['PaymentID']."` ,`".$ledger['Amount']."`,`".$ptype."`)'";

		} else {

			$delonclick = "onclick='return alert(`Please click on the edit account button to delete the account.`)'";

		}

	?>

		<a href="javascript:void(0)" <?php echo $delonclick; ?>  class="deleteAction" title="Delete Payment"><i class="fa fa-close table_ico red_ico"></i></a> 

		

		</div>

		

	</div>

	

	<?php

	$amount_balance = $amount_balance-$ledger["Amount"];

	}  
	
	/**
	* Added by Shakti on 13 Dec. 2017.
	*/
	?>
	<div id = "placeholder-div-<?php echo explode(".", $data["AccountID"])[0]."-".explode(".", $data["AccountID"])[1]; ?>"></div>
	
	<?php if(count($data["Account"]) >= 10){ ?>
	<div class="text-left" style="padding: 10px;" id="button-<?php echo explode(".", $data["AccountID"])[0]."-".explode(".", $data["AccountID"])[1]; ?>"><button type="button" class="btn redbtn btn-action" onclick="show_more_record('<?php echo $report_from;?>', '<?php echo $report_to;?>', '<?php echo $data["AccountID"]; ?>', '<?php echo $data["Account"][count($data["Account"])-1]["PaymentID"]; ?>', '<?php echo $amount_balance; ?>', 10, 30);">Show More</button></div>
	

	<?php }	
	}	

	}

	}

	?>

		

	

	

	</div>

	</div>



<div class="pagination-custom"><?php echo $paginglinks_ledger;?></div>



<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/reports/report_common.js"></script>

	<script>
	/**
	* Added by Shakti on 13 Dec. 2017.
	
	* Function Name -  show_more_record()

	* Function Description - It sends ajax request to get 30 more data.

	*/
	
	function show_more_record(start_date, end_date, account_id, payment_id, amount_balance, offset, limit){
		$('#loading-jobcapper').css('display', 'block');	
		
		var data = { start_date : start_date, end_date : end_date, account_id : account_id, payment_id : payment_id,  offset : offset, limit : limit, amount_balance : amount_balance}
		var saveData = $.ajax({
			  type: 'POST',
			  url: "<?php echo site_url('payments/show_more_record');?>",
			  data: data,
			  dataType: "text",
			  success: function(resultData) { 
				offset += limit;
				if(resultData == 1){
					window.location.reload();
				}else{
					$("#button-"+account_id.split(".")[0]+"-"+account_id.split(".")[1]+"").remove();
					$(".last-record-"+account_id.split(".")[0]+"-"+account_id.split(".")[1]+"").removeClass('ledger_separate_entry');
					$("#placeholder-div-"+account_id.split(".")[0]+"-"+account_id.split(".")[1]+"").append(resultData);
					$('#loading-jobcapper').css('display', 'none');
				}				
			  }
		});
		saveData.error(function() { alert("Something went wrong"); });
	}

   $(document).ready(function() {

        $(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").focus(function() {

            $(this).closest('.slider_content_row,.slider_content_row_2').addClass("focused");

        });

        $(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").blur(function() {

            $(this).closest('.slider_content_row,.slider_content_row_2').removeClass("focused");

        });

    });

</script>