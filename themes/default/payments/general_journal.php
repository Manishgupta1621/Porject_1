
	
	<h2 class="balance_sheet_title">		<!--Added by Shakti on 06 Dec. 2017-->				<div class="pull-left">						<form name="site_search_form" id="site_search_form" method="post" action="<?php echo site_url('payments/accounts/tab5?'.$_SERVER["QUERY_STRING"]);?>" >								<div class=" col-md-6 side_srch col-xs-15"  id="export">										<button name="export" class="double_btn greenbtn btn " type="submit" ><i class="fa fa-download" aria-hidden="true"></i></button>												</div>			</form>				</div>
		General
		<span>Journal</span>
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
							<input type="hidden" name="tab" value="journal" >
							</form>
							
                        </div>
						<div class="col-sm-31">
                            <div class="statement_txt">
								<span>Report for:</span>
								<span id="datepickerStartDate"><?php echo date("F",strtotime($report_from))?> <?php echo date("Y",strtotime($report_from))?></span> - <span id="datepickerEndDate"><?php echo date("F",strtotime($report_to))?> <?php echo date("Y",strtotime($report_to))?></span>
							</div>
                        </div>
						<div class="col-sm-25">
						
                        </div>
                        </div>
                    

					<div class="row">
					<div class="col-sm-10 hidden-xs"> </div>
					  <div class="col-sm-50 text-right">
						<div class="display_paging regular_font">
						<?php echo "Displaying $paging_result_start_journal - ".paginationDropdown('journal', $pagelimit, $per_page)." of $paging_result_total_journal";?>
						</div>
					  </div>
					  <div class="col-sm-30 text-right">
						<div class="pagination-custom"><?php echo $paginglinks_journal;?></div>
					  </div>
					</div>

					
                    </div>
                </div>
                
							
	<div class=" balanceSheetTable">
	<div class=" tab-content newchartTab">
	
	<div class="balance_sheet_row_th  ">
        <div class="col-sm-20 ">Date</div>
        <div class="col-sm-40">Account</div>
        <div class="col-sm-20">Debit</div>
        <div class="col-sm-12">Credit</div>
        <div class="col-sm-8">Action</div>
	
	</div>	
	<?php
	if(!empty($accounts_data)){
		$companyId = $this->session->userdata('CompanyID');
	foreach($accounts_data as $accountid => $journal){
	
		$ptype = '';
		if($journal['ExpenseParentID']!=''){
			$ptype = 'split_check';
		}
		if($journal['ParentID']!=''){
			$ptype = 'deposit';
		}
		if($journal['ExpenseParentID']!='' && $journal['ParentID']!=''){
			$ptype = 'split_deposit';
		}
		$firstAcc = getfirstPaymentAccount($journal["Debit"], $companyId);
		
	
	
	if(isset($journal["SplitPayment"]) && !empty ( $journal["SplitPayment"] ) ){
	
	$ii = 0;
	foreach($journal["SplitPayment"] as $journalsplit){
	
	if($firstAcc->ID !== $journal['PaymentID']){
			$deleteLink=base_url()."payments/delete/".$journalsplit['paymentID'];
			$delonclick="onclick='return deletePayment(`".$deleteLink."`,`".$journalsplit['paymentID']."` ,`".$journal['sumAmount']."`,`split_check`)'";
		} else {
			$delonclick = "onclick='return alert(`Please click on the edit account button to delete the account.`)'";
		}
	
	
	$ii++;
	$dateclass = 'col-sm-20';
	$accountnameclass = 'col-sm-40';
	if($journalsplit["ptype"]=='Credit'){
	$dateclass = 'col-sm-35';
	$accountnameclass = 'col-sm-25';
	}
	?>
	<div class="row <?php if(count($journal["SplitPayment"])==$ii){echo 'journal_separate_entry'; }else{ echo 'journal_entries'; } ?>">
        <div class="<?php echo $dateclass;?> text-left"><a class="account_text" href="<?php echo site_url('payments/index?AccountID='.$journalsplit["AccountNumber"].'&SS_finance_start_date='.$report_from.'&SS_finance_end_date='.$report_to.'&recid='.$accountid);?>"><?php echo date("m/d/Y",strtotime($journalsplit["Date"]));?></a></div>
        <div class="<?php echo $accountnameclass;?> text-left"><a class="account_text" href="<?php echo site_url('payments/index?AccountID='.$journalsplit["AccountNumber"].'&SS_finance_start_date='.$report_from.'&SS_finance_end_date='.$report_to.'&recid='.$accountid);?>"><?php echo $journalsplit["AccountName"]//.'('.$journalsplit["Debit"].')';?></a></div>
		
		<?php
		if($journalsplit["ptype"]=='Credit'){
		?>
		<div class="col-sm-16 ">&nbsp;</div>
        <div class="col-sm-16 "><a class="account_text" href="<?php echo site_url('payments/index?AccountID='.$journalsplit["AccountNumber"].'&SS_finance_start_date='.$report_from.'&SS_finance_end_date='.$report_to.'&recid='.$accountid);?>">$<?php echo number_format($journalsplit["sumAmount"],2,".",",");?></a></div>
		<?php
		}else{
		?>
		<div class="col-sm-16 "><a class="account_text" href="<?php echo site_url('payments/index?AccountID='.$journalsplit["AccountNumber"].'&SS_finance_start_date='.$report_from.'&SS_finance_end_date='.$report_to.'&recid='.$accountid);?>">$<?php echo number_format($journalsplit["sumAmount"],2,".",",");?></a></div>
        <div class="col-sm-16 ">&nbsp;</div>
		<?php
		}
		
		/* onclick="return deletePayment('<?php echo site_url('payments/delete/'.$journal["PaymentID"]);?>','<?php echo $journal["PaymentID"];?>' ,'<?php  echo $journal["Amount"];?>','')" */

		if(count($journal["SplitPayment"])==$ii){ ?>
		
			<div class="col-sm-8 "><a href="javascript:void(0)" data-target="#ajax_payment_form" data-toggle="modal" data-id="<?php echo $accountid;?>" class="open-AddDialog editAction" id="row_modal_1" onclick="editClientPayment('<?php echo site_url('jobpayment/edit/'.$accountid.'?from=viewjob&param=8');?>','Misc','miscellaneousPayment', '<?php echo $accountid;?>',this)" title="Edit Payment"><i class="fa fa-edit table_ico yellow_ico"></i> </a> &nbsp; <a href="javascript:void(0)" <?php echo $delonclick; ?> class="deleteAction" title="Delete Payment"><i class="fa fa-close table_ico red_ico"></i></a>  </div>
		<?php }
		?>
		
	</div>
	
	<?php
	
	}
	
	}else{
	
	if($firstAcc->ID !== $journal['PaymentID']){
			$deleteLink=base_url()."payments/delete/".$journal['PaymentID'];
			$delonclick="onclick='return deletePayment(`".$deleteLink."`,`".$journal['PaymentID']."` ,`".$journal['Amount']."`,`".$ptype."`)'";
		} else {
			$delonclick = "onclick='return alert(`Please click on the edit account button to delete the account.`)'";
		}

	?>
	
	<div class="row journal_entries">
        <div class="col-sm-20 text-left"><a class="account_text" href="<?php echo site_url('payments/index?AccountID='.$journal["Debit"].'&SS_finance_start_date='.$report_from.'&SS_finance_end_date='.$report_to.'&recid='.$journal["PaymentID"]);?>"><?php echo date("m/d/Y",strtotime($journal["Date"]));?></a></div>
        <div class="col-sm-40 text-left"><a class="account_text" href="<?php echo site_url('payments/index?AccountID='.$journal["Debit"].'&SS_finance_start_date='.$report_from.'&SS_finance_end_date='.$report_to.'&recid='.$journal["PaymentID"]);?>"><?php echo $journal["Debitname"]//.'('.$journal["Debit"].')';?></a></div>
        <div class="col-sm-15 "><a class="account_text" href="<?php echo site_url('payments/index?AccountID='.$journal["Debit"].'&SS_finance_start_date='.$report_from.'&SS_finance_end_date='.$report_to.'&recid='.$journal["PaymentID"]);?>">$<?php echo $journal["Amount"];?></a></div>
        <div class="col-sm-15"></div>
		
		
		
		
	</div>
	
	<div class="row journal_separate_entry">
        <div class="col-sm-35 text-left"><a class="account_text" href="<?php echo site_url('payments/index?AccountID='.$journal["Credit"].'&SS_finance_start_date='.$report_from.'&SS_finance_end_date='.$report_to.'&recid='.$journal["PaymentID"]);?>"><?php  echo date("m/d/Y",strtotime($journal["Date"]));?></a></div>
        <div class="col-sm-25 text-left"><a class="account_text" href="<?php echo site_url('payments/index?AccountID='.$journal["Credit"].'&SS_finance_start_date='.$report_from.'&SS_finance_end_date='.$report_to.'&recid='.$journal["PaymentID"]);?>"><?php  echo $journal["AccountName"]//.'('.$journal["Credit"].')';?></a></div>
        <div class="col-sm-16 "></div>
        <div class="col-sm-16"><a class="account_text" href="<?php echo site_url('payments/index?AccountID='.$journal["Credit"].'&SS_finance_start_date='.$report_from.'&SS_finance_end_date='.$report_to.'&recid='.$journal["PaymentID"]);?>">$<?php  echo $journal["Amount"];?></a></div>
	
		<div class="col-sm-8 "><a href="javascript:void(0)" data-target="#ajax_payment_form" data-toggle="modal" data-id="<?php echo $journal["PaymentID"];?>" class="open-AddDialog editAction" id="row_modal_1" onclick="editClientPayment('<?php echo site_url('jobpayment/edit/'.$journal["PaymentID"].'?from=viewjob&param=8');?>','Misc','miscellaneousPayment', '<?php echo $journal["PaymentID"];?>',this)" title="Edit Payment"><i class="fa fa-edit table_ico yellow_ico"></i> </a> &nbsp; 
	<?php
		
	?>
		<a href="javascript:void(0)" <?php echo $delonclick; ?>  class="deleteAction" title="Delete Payment"><i class="fa fa-close table_ico red_ico"></i></a>		</div>
		
	</div>
	<?php
	}
	}
	
	
	}
	
	?>
		
	
	
	</div>
	</div>

	
    <div class="row">
	<div class="col-sm-10 hidden-xs"> </div>
	  <div class="col-sm-50 text-right">
		<div class="display_paging regular_font">
		<?php echo "Displaying $paging_result_start_journal - ".paginationDropdown('journal', $pagelimit, $per_page)." of $paging_result_total_journal";?>
		</div>
	  </div>
	  <div class="col-sm-30 text-right">
		<div class="pagination-custom"><?php echo $paginglinks_journal;?></div>
	  </div>
	</div>

<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/reports/report_common.js"></script>
	<script>
   $(document).ready(function() {
        $(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").focus(function() {
            $(this).closest('.slider_content_row,.slider_content_row_2').addClass("focused");
        });
        $(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").blur(function() {
            $(this).closest('.slider_content_row,.slider_content_row_2').removeClass("focused");
        });
    });
</script>