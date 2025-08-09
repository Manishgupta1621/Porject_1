<?php   
		
		/*Creating html by looping through $ledgerdata array.*/

		$accountrow = 0;

		foreach($ledgerdata["Account"] as $ledger){

		$accountrow++;

		

		?>

		<div class="row journal_entries <?php if(count($ledgerdata["Account"])==$accountrow){  echo 'ledger_separate_entry last-record-'.explode(".", $account_id)[0]."-".explode(".", $account_id)[1]; } ?>">

			<div class="col-sm-15 text-left"><a class="account_text" href="<?php echo site_url('payments/index?AccountID='.$account_id.'&SS_finance_start_date='.$report_from.'&SS_finance_end_date='.$report_to.'&recid='.$ledger["PaymentID"]);?>"><?php echo date("m/d/Y",strtotime($ledger["Date"]));?></a></div>

			<div class="col-sm-25 text-left"><a class="account_text" href="<?php echo site_url('payments/index?AccountID='.$account_id.'&SS_finance_start_date='.$report_from.'&SS_finance_end_date='.$report_to.'&recid='.$ledger["PaymentID"]);?>"><?php echo $ledger["Debitname"]//.'('.$ledger["Debit"].')';?></a></div>

			<?php

			if($ledger["Amount"]<0){

			?>

			<div class="col-sm-15 "></div>

			<div class="col-sm-15 text-right"><a class="account_text" href="<?php echo site_url('payments/index?AccountID='.$account_id.'&SS_finance_start_date='.$report_from.'&SS_finance_end_date='.$report_to.'&recid='.$ledger["PaymentID"]);?>">$<?php echo number_format(abs($ledger["Amount"]),2,".",",");?></a></div>

			

			<?php

			}else{

			?>

			<div class="col-sm-15  text-right"><a class="account_text" href="<?php echo site_url('payments/index?AccountID='.$account_id.'&SS_finance_start_date='.$report_from.'&SS_finance_end_date='.$report_to.'&recid='.$ledger["PaymentID"]);?>">$<?php echo number_format(abs($ledger["Amount"]),2,".",",");?></a></div>

			<div class="col-sm-15 "></div>

			<?php

			}

		   ?>

			<div class="col-sm-11  text-right"><a class="account_text" href="<?php echo site_url('payments/index?AccountID='.$account_id.'&SS_finance_start_date='.$report_from.'&SS_finance_end_date='.$report_to.'&recid='.$ledger["PaymentID"]);?>">$<?php echo number_format($ledger["Amount"],2,".",",");?></a></div>

			

			<div class="col-sm-11 text-right"><a class="account_text" href="<?php echo site_url('payments/index?AccountID='.$account_id.'&SS_finance_start_date='.$report_from.'&SS_finance_end_date='.$report_to.'&recid='.$ledger["PaymentID"]);?>">$<?php echo number_format($amount_balance, 2, ".", ",");?></a></div>

			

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
		if(count($ledgerdata["Account"]) >= 30){
		?>
		
		<div class="text-left" style="padding: 10px;" id="button-<?php echo explode(".", $account_id)[0]."-".explode(".", $account_id)[1]; ?>"><button type="button" class="btn redbtn btn-action" onclick="show_more_record('<?php echo $report_from;?>', '<?php echo $report_to;?>', '<?php echo $account_id; ?>', '<?php echo $ledgerdata["Account"][count($ledgerdata["Account"])-1]["PaymentID"]; ?>', '<?php echo $amount_balance; ?>', <?php echo $offset + $limit; ?>, <?php echo $limit; ?>);">Show More</button></div>
		
		<?php }