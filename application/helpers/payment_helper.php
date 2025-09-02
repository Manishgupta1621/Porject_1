<?php

	function getTitle($type){
		return '<h1 class="panel_title">Add '.$type.' Payment</h1>';
	}

	function getPaymentType($PaymentType){
		foreach($PaymentType as $type) {
			$option.='<option value="'.$type['ID'].'">'.$type['Name'].'</option>';
		}
		return '<div class="form-group col-md-20"><label class="control-label">Payment Type:<span class="text-danger">*</span></label><select class="form-control" name="payment_type" id="payment_type"  onchange="change_payment_type(this.value)">
		<option value=""></option>'.$option.'</select></div><div class="form-group col-md-20" id="payment_check_option"><label class="control-label">Check #:<span class="text-danger">*</span></label><input type="text" class="form-control" name="check" id="check" maxlength="15" value=""></div>';
	}

	function getAccountDropdown($AccountOption){
		foreach($AccountOption as $type) {
			$balance=($type['Balance']=='')?'$0.00':'$'.$type['Balance'];
			$option.='<option value="'.$type['AccountID'].'">'.$type['Name'].' '.$balance.'</option>';

		}
		return '<div class="form-group col-md-50"><label>Accounts<span class="color-red">*</span></label><select name="trasfer_payment_account_id" id="trasfer_payment_account_id"  class="form-control ">  <option value="">Select Account</option>'.$option.'</select></div>';
	}

	function addAccount(){
		return "<a href='javascript:void(0)' onclick='accountAction('accountbase','add')' class='btn blackbtn smallbtn btn-action open-AddDialogAccount job_green'>Add Account</a>";
	}

	function getDateAmount(){
		return '<div class="form-group col-md-20"><label class="control-label">Date:<span class="text-danger">*</span></label><input type="text" class="form-control" name="payment_date" id="payment_date_add"  value=""></div><div class="form-group col-md-20"><label class="control-label">Amount:<span class="text-danger">*</span></label><input type="text" name="amount" id="amount"  maxlength="15" class="form-control curMask" value=""><div class=" col-md-20"> </div></div>';
	}

	function getVendorDropdown($vendor){
		foreach($vendor as $key => $vendors){
			$option.='<option value="'.$vendors['VendorID'].'" >'.ucfirst($vendors['Name']).'</option>';
		}
		return '<div class="form-group col-md-80"><div class=""><label class="control-label">Vendor:<span class="text-danger">*</span></label>
			<select class="form-control modified_drop" name="recipient" id="recipient" data-parsley-required data-parsley-error-message="The Vendor field is required">';
	}

	/*
		common method for getting account listing
	*/
	function getAccountListItem($record){
		if($record['Balance']<0){
				$balnce=number_format($record['Balance'], 2, '.', ',');
				$Balance=str_replace("-","- $",$balnce);
			}else{
				$Balance="$".number_format($record['Balance'], 2, '.', ',');
			}
		
		return '<li><a href="' . site_url('payments/index?AccountID='.$record['AccountID']) . '">'. '<span title="Account name" data-toggle="tooltip" class="acc_name">'. $record['Name'] .'</span>'. ' <span class="acc_balance" data-toggle="tooltip" title="Account Balance">'. (($Balance != "" && $Balance != NULL) ?$Balance: '$0.00'). '</span></a></li>';
	}
	
	/*
		common method for getting account according to grouping category
		this method is for account listing page
		*/
	
	function getAccountCategoryList($accounts,$type='',$totaltext=''){
		$accountList=array();
		if(!empty($accounts) && !empty($type)){
			foreach($accounts as $account){
				if($type==$account['Type']){
					$category=$account['Category'];
					if($type=='Liability'){
						$category=($account['Category']=='Long Term Liability')?'Long Term Liability':'Short Term Liability';
					}
					$accountList[$category]['Balance']+=$account['Balance'];
					$accountList[$category][]=$account;
				}
			}
			
			//pr($accountList);
			
			$accountListHtml='';
			if(!empty($accountList)){
				$maintotal = 0;

				foreach($accountList as $key=>$val){
					$accountBalance=number_format($accountList[$key]['Balance'],2, '.', ',');
					$accountTableHtml=(is_array($accountList[$key]))?getAccountListTable($accountList[$key] , $type):'';
					$accountTableDiv=(is_array($accountList[$key]))?getAccountListDiv($accountList[$key]):'';
					//pr($accountList[$key]);
					$maintotal+=$accountList[$key]["Balance"];
					
					
					if($type=='Capital' && $accountList[$key][0]['Category']=='Capital'){
					$maintotal+=profitLossAmount('account_list');
					}
					
					//print_r($accountList[$key]);
					$accountListHtml.='<div class="transaction_title">
								<h3>'.$key.'</h3>
							</div>'.$accountTableHtml;
					
					if($type=='Capital' && $accountList[$key][0]['Category']=='Capital'){
					$accountListHtml.='<div class="transaction_title">
								<h3>Retained Earnings</h3>
							</div><div class="allDetailsOuter_wrrper">
<span class="accountNumberTransaction col-md-20" >&nbsp;</span>
	<div class="transaction_row_td col-md-80">
	<div class="col-md-50 col-xs-60"> <a target="_blank" href="'.site_url('reports/profitLoss').'">Retained Earnings</a> </div>	
	<div class="col-md-50 col-xs-40">
		<span class="amount_digit col-md-60">$'.number_format(profitLossAmount('account_list'),2,".",",").'</span>
		<a href="javascript:void(0);" id="edit_account" class="open-AddDialogAccount fa fa-edit table_ico yellow_ico" title="Edit Account" style="" > </a>
		
	</div>	
</div>
</div>';
					}
					
					//$accountListHtml.='<div class="common_table finance_page new_row_finance_sec"><div class="finance_table"><h3 class="modified_head_finance"><span>'.$key.'</span><!--<p class="payment_total_value">TOTAL:$<i class="view-job-payment-list-span">'.numberFormat($accountBalance).'</i></p>--></h3>'.$accountTableHtml.$accountTableDiv.'</div></div>';
				}
				
				$accountListHtml.='
				
				
				
				<div class="totalValueAssets">
								<div class="col-md-60 col-xs-60"><span class="totalAmountValueTitle">'.$totaltext.':</span></div>
								<div class="col-md-40 col-xs-40"><span class="totalAmountValue">'.numberFormat($maintotal).'</span></div>
							</div>';
				
			}
			return $accountListHtml;		
		}
	}
	
	function getAccountCategoryExpCogsList($accounts){
		$accountList=array();
		if(!empty($accounts)){
			foreach($accounts as $account){
				if(($account['Type']=='Expenses' || $account['Type']=='COGS')){
						$category=($account['Type']=="COGS")?'COGS':'Expenses';
						$accountList[$category]['Balance']+=$account['Balance'];
						$accountList[$category][]=$account;
					}
			}
			
			$accountListHtml='';
			if(!empty($accountList)){
				
				foreach($accountList as $key=>$val){
					$accountBalance=number_format($accountList[$key]['Balance'],2, '.', ',');
					$accountTableHtml=(is_array($accountList[$key]))?getAccountListTable($accountList[$key]):'';
					$accountTableDiv=(is_array($accountList[$key]))?getAccountListDiv($accountList[$key]):'';
					$accountListHtml.='<div class="common_table finance_page new_row_finance_sec"><div colspan="5"><div class="finance_table"><h2 class="modified_head_finance"><span>'.$key.'</span><!--<p class="payment_total_value">TOTAL:$<i class="view-job-payment-list-span">'.numberFormat($accountBalance).'</i></p>--></h2>'.$accountTableHtml.$accountTableDiv.'</div></div></div>';
				}
			}
			return $accountListHtml;		
		}	
	}
		
	
	/*
		inner method of getAccountCategoryList for generating table
		html according to category
	*/
	function getAccountListTable($categoryAccounts , $type){
		$accountTableHtml='';
		if($categoryAccounts){
			unset($categoryAccounts['Balance']);
			$ii=1;
			foreach($categoryAccounts as $accounts){
				$date=date('m/d/Y');
				$accountTableHtml.='<div class="allDetailsOuter_wrrper">
								<span class="accountNumberTransaction col-md-20" >&nbsp;</span>
								<div class="transaction_row_td col-md-80">
									<div class="col-md-50 col-xs-60"> <a href="'.base_url().'payments/index?AccountID='.$accounts['AccountID'].'">'.$accounts['Name'].'</a> </div>	
									<div class="col-md-50 col-xs-40">
										<span class="amount_digit col-md-60">'.numberFormat($accounts['Balance']).'</span>
										<a href="javascript:void(0);" id="edit_account" class="open-AddDialogAccount fa fa-edit table_ico yellow_ico" title="Edit Account" style="" onclick="edit_account_section(\''.$accounts['AccountID'].'\')"> </a>
										
									</div>	</div>';
									
									/* 
									if($type=='Capital' && count($categoryAccounts)==$ii && $accounts['Category']=='Capital'){
									$accountTableHtml.='
									<span class="accountNumberTransaction col-md-20" >&nbsp;</span>
									<div class="transaction_row_td col-md-80">
									<div class="col-md-50 col-xs-60"> <a href="javascript:void(0)">Retained Earnings</a> </div>	
									<div class="col-md-50 col-xs-40">
										<span class="amount_digit col-md-60">$'.number_format(profitLossAmount('account_list'),2,".",",").'</span>
										<a href="javascript:void(0);" id="edit_account" class="open-AddDialogAccount fa fa-edit table_ico yellow_ico" title="Edit Account" style="" > </a>
										
									</div>	
								</div> ';
									
									} */
									
							$accountTableHtml.='	
							</div>';
							
				
				//<a class="fa fa-edit table_ico yellow_ico editAction" title="" href="http://192.168.5.130/jobcapper/edit-job/634"> </a>
				
				//$accountTableHtml.='<div class="common_table finance_page new_row_finance_sec"><div class="col-md-20 col-xs-100"><a href="'.base_url().'payments/index?AccountID='.$accounts['AccountID'].'">'.$accounts['Name'].'</a></div><div class="borderTopselectId"><div class="col-md-20 col-xs-50">*'.$accounts['AccountID'].'</div><div class="col-md-20 col-xs-50"><select class="accountListActions"><option>Actions</option><option value="transfer_funds">Transfer Funds</option><option value="'.$accounts['AccountID'].'">View</option></select></div></div><div class="borderTopBalAmt"><div class="col-md-20 col-xs-50 dateShow">'.$date.'</div><div class="col-md-20 col-xs-50 balShow">'.numberFormat($accounts['Balance']).'</div></div></div>';
			
			$ii++;
			}
		}else{
			$accountTableHtml.='<div>No account found</div>';
		}	
		//$accountTableHtml.='</tbody></table>';
		return $accountTableHtml;
	}
	
	/*
		inner method of getAccountCategoryList for generating div
		html according to category
	*/
	function getAccountListDiv($categoryAccounts){ return false;
		$ci=get_instance();
		$accountTableDiv='<div class="mobile_only_table mobile_accordian"><div class="table_head_parent"><div class="table_row"><div class="table_head">Name</div><div class="table_head">Account</div><div class="table_head">As of</div><div class="table_head">Balance</div><div class="table_head">I want to</div></div></div><div class="table_data_parent">';
		if($categoryAccounts){
			unset($categoryAccounts['Balance']);
			foreach($categoryAccounts as $accounts){
				$date=date('m/d/Y');
				$accountTableDiv.='<div class="accordion"><h3><span><a href="'.base_url().'payments/index?AccountID='.$accounts['AccountID'].'">'.$accounts['Name'].'</a></span><i>Balance</i></h3><div class="table_row"><div class="table_data">'.$accounts['Name'].'</div><div class="table_data">*'.$accounts['AccountID'].'</div><div class="table_data">'.numberFormat($accounts['Balance']).'</div><div class="table_data">'.$date.'</div><div class="table_data"><select class="accountListActions"><option>Actions</option><option value="transfer_funds">Transfer Funds</option><option value="'.$accounts['AccountID'].'">View</option></select></div></div></div>';
			}
		}else{
			$accountTableDiv.='<div class="accordion">No account found</div>';
		}
		$accountTableDiv.='</div></div>';
		return $accountTableDiv;
	}
	
	function notifyPayments($paymentRecord){
	$content = '';
	
	foreach($paymentRecord as $payment){
	//pr($payment);
	$content .= '<tr><td>'.date('m/d/Y',strtotime($payment["Date"])).'</td><td>'.$payment["CheckNum"].'</td><td>$'.$payment["Amount"].'</td></tr>';
	}

    return $content;
	
	}
	
	
	function sumPayments($paymentRecord){
	$totamount = '';
		foreach($paymentRecord as $payment){
		//pr($payment);
		$totamount += $payment["Amount"];
		}

		return $totamount;
	
	}
	
	
	/*
		common method for getting job view payments listing
	*/
	function getJobViewPayments($payments,$notesShown,$type,$role){
		$paymentArrayIDS=array();
		$ci = get_instance();
		if(!empty($payments)) {
			$paymentHtml='';
			$paymentTotal=0.00;

			foreach($payments as $record) {
				if(in_array($record['ID'],$paymentArrayIDS)){
					continue;
				}
				
				if($record["TransactionTypeId"]==10){
				$paymentTotal-=$record['Amount'];
				}else{
				$paymentTotal+=$record['Amount'];
				}
				
				
				
				$totalNotes=0;
				if(!empty($record['Note'])){
					$totalNotes++;
				}
				array_push($paymentArrayIDS,$record['ID']);
			}
			
			$paidtodivsize = '14';
			$paidtodivtype = '14';
			$paidtodivAmt = '20';
			switch($type){
				case 'client':
				$elementId='jobViewClientPayment';
				break;
				case 'material':
				$paidtodivsize = '19';
				$paidtodivtype = '9';
				$elementId='materialpayment';
				break;
				case 'labor':
				$elementId='laborpayment';
				$paidtodivsize = '21';
				$paidtodivtype = '9';
				$paidtodivAmt = '18';
				break;
				case 'misc':
				$elementId='miscellaneousPayment';
				$paidtodivsize = '21';
				$paidtodivtype = '9';
				$paidtodivAmt = '18';
				break;
				case 'salesrep':
				$elementId='salespayment';
				$paidtodivsize = '21';
				$paidtodivtype = '9';
				$paidtodivAmt = '18';
				break;
				default:
				$elementId='managerpayment';
				$paidtodivsize = '21';
				$paidtodivtype = '9';
				$paidtodivAmt = '18';
				break;
			}
			$paymentArrayIDS=[];
			
			
			
		
			
			foreach($payments as $record) {
				if(in_array($record['ID'],$paymentArrayIDS)){
					continue;
				}
				
				
				$parentrec = '';
				$totalAmt = '';
				$paymenttype = '';
				if($record['ExpenseParentID']>0){
				$parentrec = ' <img alt="" title="Split Cheque" src="'.base_url().'themes/default/assets/images/checkbook-icon.jpg" width="25px">';
				$paymenttype = 'split_check';
				
				$totalamountArr = (array)$ci->UniversalModel->getRecords(TABLE_PAYMENT,array( 'ExpenseParentID'=> $record['ExpenseParentID']));
				
				foreach($totalamountArr as $totalamount){
				if($totalamount["EntityType"]=='ExpTotal'){
				continue;
				}
				$totalAmt += $totalamount["Amount"];
				}
				
				}
				if($record['PayParentID']>0){
				$parentrec .= ' <i title="Deposit" class="fa fa-money green_text_ico table_ico" aria-hidden="true"></i>';
				$paymenttype = 'deposit';
				
				$totalamount = (array)$ci->UniversalModel->getRecord(TABLE_PAYMENT,array('ID' => $record['PayParentID']));
				$totalAmt = $totalamount["Amount"];
				
				}
				
				$editHtml="onclick=editClientPayment('".base_url()."jobpayment/edit/".$record['ID']."?from=viewjob&param=".$role."&paymentType=".$paymenttype."','".ucfirst($type)."','".$elementId."','".$record['ID']."',this)";
				$href="javascript:void(0);";
				if($record['ParentID']){
					$editHtml="";
					$href=base_url()."payments/index?AccountID=10004.000001&deposit=1&pid=".$record['ParentID'];
				}
				
				$deleteHtml="onclick=deleteSlidePayment(this,'".base_url()."jobpayment/delete/".$record['ID']."?from=viewjob&param=".$role."','".number_format(str_replace('-','',$record['Amount']),2)."','".$paymenttype."','".$totalAmt."','".$record['ID']."')";
				

				if($notesShown==1){
				$totalNotes = 1;
						if(isset($record['Name']) && $record['Name']!=""){
							$nameEntity = $record['Name'];
						}elseif(isset($record['PersonName']) && $record['PersonName']!=""){
							$nameEntity = $record['PersonName'];
						}elseif(isset($record['ClientName']) && $record['ClientName']!=""){
							$nameEntity = $record['ClientName'];
						}elseif(isset($record['VendorName']) && $record['VendorName']!=""){
							$nameEntity = $record['VendorName'];
						}else {
							$nameEntity = $record['Name'];
						}
						
						
					$NotesPaidHtml="<div  class=\"col-xs-33 col-md-".$paidtodivsize." hidden-xs mob_td_view text-left\" class='text-success notesHtmlClone'>".$nameEntity."&nbsp;&nbsp; <a class='nocolor' onclick='getPaymentNote(".$record['ID'].")' href='javascript:void(0);' data-toggle='tooltip' title='".(($record['Note']!="")?$totalNotes:'')."'>".((!empty($record['Note']))?"<span class='counter_note'><label>".$totalNotes."</label></label><img src='".SITE_THEME."default/assets/images/note_icon_job.png' width='30' height='30'/></span>":"")."</a></div>";
					
					$NotesPaidHtml_mobile="<div  class=\"col-xs-50 col-md-".$paidtodivsize." hidden-md hidden-lg hidden-sm mob_td_view text-left\" class='text-success notesHtmlClone'>".$nameEntity."&nbsp;&nbsp; <a class='nocolor' onclick='getPaymentNote(".$record['ID'].")' href='javascript:void(0);' data-toggle='tooltip' title='".(($record['Note']!="")?$totalNotes:'')."'>".((!empty($record['Note']))?"<span class='counter_note'><label>".$totalNotes."</label></label><img src='".SITE_THEME."default/assets/images/note_icon_job.png' width='30' height='30'/></span>":"")."</a></div>";
					
				}else{
					$NotesPaidHtml="<div class=\"col-xs-33 col-md-".$paidtodivsize." hidden-xs mob_td_view text-left\">".$record['Name'].((strpos($record['Amount'], '-') !== false)?"(Refund)":"")."</div>";
					$NotesPaidHtml_mobile="<div class=\"col-xs-50 col-md-".$paidtodivsize." hidden-md hidden-lg hidden-sm mob_td_view text-left\">".$record['Name'].((strpos($record['Amount'], '-') !== false)?"(Refund)":"")."</div>";
				}
				
				//$".number_format(str_replace('-','',$record['Amount']),2).((strpos($record['Amount'], '-') !== false)?'(Refund)':'')." ".(?"(".$record["transtypename"].")":"")." 
				
				$paymentamt = '$ '.number_format(str_replace('-','',$record['Amount']),2);
				if(isset($record["transtypename"]) && $record["transtypename"]!=''){
				$paymentamt = '<span class="redtext">$ ('.number_format(str_replace('-','',$record['Amount']),2).') '.$record["transtypename"].'</span>';
				}
				
				$checkdata = $record['CheckNum'];
				if($record['payTypeName']!=PAYMENT_TYPE_CHECK_NAME){
				$checkdata = $record['payTypeName'];
				}
				
				
				if($elementId == 'materialpayment'){
					$paymentHtml.="<div class=\"view_job_role_row text-center\" id=\"paymentRec".$record['ID']."\"><div class=\"col-xs-33 col-md-17 mob_td_view text-left\">".date('m/d/y',strtotime($record['Date']))."</div><div class=\"col-xs-33 col-md-17 mob_td_view text-left\">".$checkdata."<input type='hidden' id='checknum_".$elementId."_".$record['ID']."' value='".$record['PaymentTypeID']."'/><input type='hidden' class='jobViewPaymentTotalAmount' value='".number_format($paymentTotal,2)."'/></div>".$NotesPaidHtml."<div  class=\"col-xs-33 hidden-xs col-md-".$paidtodivtype." mob_td_view text-center\"> ".$parentrec."</div><div  class=\"hidden-xs col-xs-33 col-md-".$paidtodivAmt." mob_td_view text-left\" style='text-align:right;'>".$paymentamt."</div><div class=\"col-xs-33 col-md-18 mob_td_view text-center editActionall\">".((check_privileges('edit-material-payment')==true)?
					"<a class='editAction'  title='Edit payment' href='".$href."' ".$editHtml."><span class='fa fa-edit table_ico yellow_ico'></span></a>":"")."<input type='hidden' id='paidto_".$elementId."_".$record['ID']."' value='".$record['Name']."'/><input type='hidden' id='account_type_".$elementId."_".$record['ID']."' value='".(($type=='client'?$record['Debit']:$record['Credit']))."'/>".((check_privileges('delete-material-payment')==true)?"<a href='javascript:void(0);' title='Delete payment' class='deleteAction' ".$deleteHtml."><span class='fa fa-close table_ico red_ico'></span></a>":"")."</div><div class=\"bordrTopMobView\">".$NotesPaidHtml_mobile."<div  class=\"col-xs-50 hidden-md hidden-lg hidden-sm col-md-".$paidtodivAmt." mob_td_view text-left \" style='text-align:right;'>".$paymentamt."</div></div></div>";
				}else if($elementId == 'laborpayment'){
					$paymentHtml.="<div class=\"view_job_role_row text-center\" id=\"paymentRec".$record['ID']."\"><div class=\"col-xs-33 col-md-17 mob_td_view text-left\">".date('m/d/y',strtotime($record['Date']))."</div><div class=\"col-xs-33 col-md-17 mob_td_view text-left\">".$checkdata."<input type='hidden' id='checknum_".$elementId."_".$record['ID']."' value='".$record['PaymentTypeID']."'/><input type='hidden' class='jobViewPaymentTotalAmount' value='".number_format($paymentTotal,2)."'/></div>".$NotesPaidHtml."<div  class=\"col-xs-33 hidden-xs col-md-".$paidtodivtype." mob_td_view text-center\"> ".$parentrec."</div><div  class=\"hidden-xs col-xs-33 col-md-".$paidtodivAmt." mob_td_view text-left\" style='text-align:right;'>".$paymentamt."</div><div class=\"col-xs-33 col-md-18 mob_td_view text-center editActionall\">".((check_privileges('edit-labor-payment')==true)?
					"<a class='editAction'  title='Edit payment' href='".$href."' ".$editHtml."><span class='fa fa-edit table_ico yellow_ico'></span></a>":"")."<input type='hidden' id='paidto_".$elementId."_".$record['ID']."' value='".$record['Name']."'/><input type='hidden' id='account_type_".$elementId."_".$record['ID']."' value='".(($type=='client'?$record['Debit']:$record['Credit']))."'/>".((check_privileges('delete-labor-payment')==true)?"<a href='javascript:void(0);' title='Delete payment' class='deleteAction' ".$deleteHtml."><span class='fa fa-close table_ico red_ico'></span></a>":"")."</div><div class=\"bordrTopMobView\">".$NotesPaidHtml_mobile."<div  class=\"col-xs-50 hidden-md hidden-lg hidden-sm col-md-".$paidtodivAmt." mob_td_view text-left \" style='text-align:right;'>".$paymentamt."</div></div></div>";
				}else if($elementId == 'miscellaneousPayment'){
					$paymentHtml.="<div class=\"view_job_role_row text-center\" id=\"paymentRec".$record['ID']."\"><div class=\"col-xs-33 col-md-17 mob_td_view text-left\">".date('m/d/y',strtotime($record['Date']))."</div><div class=\"col-xs-33 col-md-17 mob_td_view text-left\">".$checkdata."<input type='hidden' id='checknum_".$elementId."_".$record['ID']."' value='".$record['PaymentTypeID']."'/><input type='hidden' class='jobViewPaymentTotalAmount' value='".number_format($paymentTotal,2)."'/></div>".$NotesPaidHtml."<div  class=\"col-xs-33 hidden-xs col-md-".$paidtodivtype." mob_td_view text-center\"> ".$parentrec."</div><div  class=\"hidden-xs col-xs-33 col-md-".$paidtodivAmt." mob_td_view text-left\" style='text-align:right;'>".$paymentamt."</div><div class=\"col-xs-33 col-md-18 mob_td_view text-center editActionall\">".((check_privileges('edit-miscellaneous-payment')==true)?
					"<a class='editAction'  title='Edit payment' href='".$href."' ".$editHtml."><span class='fa fa-edit table_ico yellow_ico'></span></a>":"")."<input type='hidden' id='paidto_".$elementId."_".$record['ID']."' value='".$record['Name']."'/><input type='hidden' id='account_type_".$elementId."_".$record['ID']."' value='".(($type=='client'?$record['Debit']:$record['Credit']))."'/>".((check_privileges('delete-miscellaneous-payment')==true)?"<a href='javascript:void(0);' title='Delete payment' class='deleteAction' ".$deleteHtml."><span class='fa fa-close table_ico red_ico'></span></a>":"")."</div><div class=\"bordrTopMobView\">".$NotesPaidHtml_mobile."<div  class=\"col-xs-50 hidden-md hidden-lg hidden-sm col-md-".$paidtodivAmt." mob_td_view text-left \" style='text-align:right;'>".$paymentamt."</div></div></div>";
				}else if($elementId == 'salespayment'){
					$paymentHtml.="<div class=\"view_job_role_row text-center\" id=\"paymentRec".$record['ID']."\"><div class=\"col-xs-33 col-md-17 mob_td_view text-left\">".date('m/d/y',strtotime($record['Date']))."</div><div class=\"col-xs-33 col-md-17 mob_td_view text-left\">".$checkdata."<input type='hidden' id='checknum_".$elementId."_".$record['ID']."' value='".$record['PaymentTypeID']."'/><input type='hidden' class='jobViewPaymentTotalAmount' value='".number_format($paymentTotal,2)."'/></div>".$NotesPaidHtml."<div  class=\"col-xs-33 hidden-xs col-md-".$paidtodivtype." mob_td_view text-center\"> ".$parentrec."</div><div  class=\"hidden-xs col-xs-33 col-md-".$paidtodivAmt." mob_td_view text-left\" style='text-align:right;'>".$paymentamt."</div><div class=\"col-xs-33 col-md-18 mob_td_view text-center editActionall\">".((check_privileges('edit-sales-rep-payment')==true)?
					"<a class='editAction'  title='Edit payment' href='".$href."' ".$editHtml."><span class='fa fa-edit table_ico yellow_ico'></span></a>":"")."<input type='hidden' id='paidto_".$elementId."_".$record['ID']."' value='".$record['Name']."'/><input type='hidden' id='account_type_".$elementId."_".$record['ID']."' value='".(($type=='client'?$record['Debit']:$record['Credit']))."'/>".((check_privileges('delete-sales-rep-payment')==true)?"<a href='javascript:void(0);' title='Delete payment' class='deleteAction' ".$deleteHtml."><span class='fa fa-close table_ico red_ico'></span></a>":"")."</div><div class=\"bordrTopMobView\">".$NotesPaidHtml_mobile."<div  class=\"col-xs-50 hidden-md hidden-lg hidden-sm col-md-".$paidtodivAmt." mob_td_view text-left \" style='text-align:right;'>".$paymentamt."</div></div></div>";
				}else{
					$paymentHtml.="<div class=\"view_job_role_row text-center\" id=\"paymentRec".$record['ID']."\"><div class=\"col-xs-33 col-md-17 mob_td_view text-left\">".date('m/d/y',strtotime($record['Date']))."</div><div class=\"col-xs-33 col-md-17 mob_td_view text-left\">".$checkdata."<input type='hidden' id='checknum_".$elementId."_".$record['ID']."' value='".$record['PaymentTypeID']."'/><input type='hidden' class='jobViewPaymentTotalAmount' value='".number_format($paymentTotal,2)."'/></div>".$NotesPaidHtml."<div  class=\"col-xs-33 hidden-xs col-md-".$paidtodivtype." mob_td_view text-center\"> ".$parentrec."</div><div  class=\"hidden-xs col-xs-33 col-md-".$paidtodivAmt." mob_td_view text-left\" style='text-align:right;'>".$paymentamt."</div><div class=\"col-xs-33 col-md-18 mob_td_view text-center editActionall\">".((check_privileges('edit-client-payment')==true)?
					"<a class='editAction'  title='Edit payment' href='".$href."' ".$editHtml."><span class='fa fa-edit table_ico yellow_ico'></span></a>":"")."<input type='hidden' id='paidto_".$elementId."_".$record['ID']."' value='".$record['Name']."'/><input type='hidden' id='account_type_".$elementId."_".$record['ID']."' value='".(($type=='client'?$record['Debit']:$record['Credit']))."'/>".((check_privileges('delete-client-payment')==true)?"<a href='javascript:void(0);' title='Delete payment' class='deleteAction' ".$deleteHtml."><span class='fa fa-close table_ico red_ico'></span></a>":"")."</div><div class=\"bordrTopMobView\">".$NotesPaidHtml_mobile."<div  class=\"col-xs-50 hidden-md hidden-lg hidden-sm col-md-".$paidtodivAmt." mob_td_view text-left \" style='text-align:right;'>".$paymentamt."</div></div></div>";
				}
				// $paymentHtml.="<div class=\"view_job_role_row text-center\" id=\"paymentRec".$record['ID']."\"><div class=\"col-xs-33 col-md-17 mob_td_view text-left\">".date('m/d/y',strtotime($record['Date']))."</div><div class=\"col-xs-33 col-md-17 mob_td_view text-left\">".$checkdata."<input type='hidden' id='checknum_".$elementId."_".$record['ID']."' value='".$record['PaymentTypeID']."'/><input type='hidden' class='jobViewPaymentTotalAmount' value='".number_format($paymentTotal,2)."'/></div>".$NotesPaidHtml."<div  class=\"col-xs-33 hidden-xs col-md-".$paidtodivtype." mob_td_view text-center\"> ".$parentrec."</div><div  class=\"hidden-xs col-xs-33 col-md-".$paidtodivAmt." mob_td_view text-left\" style='text-align:right;'>".$paymentamt."</div><div class=\"col-xs-33 col-md-18 mob_td_view text-center editActionall\">".((check_privileges('edit-client-payment')==true)?
				// 	"<a class='editAction'  title='Edit payment' href='".$href."' ".$editHtml."><span class='fa fa-edit table_ico yellow_ico'></span></a>":"")."<input type='hidden' id='paidto_".$elementId."_".$record['ID']."' value='".$record['Name']."'/><input type='hidden' id='account_type_".$elementId."_".$record['ID']."' value='".(($type=='client'?$record['Debit']:$record['Credit']))."'/>".((check_privileges('delete-client-payment')==true)?"<a href='javascript:void(0);' title='Delete payment' class='deleteAction' ".$deleteHtml."><span class='fa fa-close table_ico red_ico'></span></a>":"")."</div><div class=\"bordrTopMobView\">".$NotesPaidHtml_mobile."<div  class=\"col-xs-50 hidden-md hidden-lg hidden-sm col-md-".$paidtodivAmt." mob_td_view text-left \" style='text-align:right;'>".$paymentamt."</div></div></div>";
				// }
				array_push($paymentArrayIDS,$record['ID']);
			}
		}else{
		
					
			$paymentHtml='<tr class="empty_row_payment"><td colspan="5" align="center" class="text-center"><i class="fa fa-plus addAction"></i> Add your first '.$type.' Payment</td></tr>';
		}
		echo $paymentHtml;die;
	}
	
	
/*
		common method for getting job view invoice listing
	*/
	function getJobViewInvoices($payments,$notesShown,$type,$role, $jobBaseId){
		$paymentArrayIDS=array();
		$ci = get_instance();
		if(!empty($payments)) {
			$paymentHtml='';
			$paymentTotal=0.00;
			foreach($payments as $record) {
				if(in_array($record['ID'],$paymentArrayIDS)){
					continue;
				}
				
				$paymentTotal+=$record['Amount'];
								
				$totalNotes=0;
				if(!empty($record['Note'])){
					$totalNotes++;
				}
				array_push($paymentArrayIDS,$record['ID']);
			}
			$elementId='invoicePayment';
			
			$paymentArrayIDS=[];
			foreach($payments as $record) {
				if(in_array($record['InvoiceNumber'],$paymentArrayIDS)){
					continue;
				}
				
				
				//$parentrec = '';
				$totalAmt = 0;
				$paymenttype = '';
				if($record['InvoiceParentID']>0){
					/*$parentrec = ' <img alt="" title="Split Cheque" src="'.base_url().'themes/default/assets/images/checkbook-icon.jpg" width="25px">';
					$paymenttype = 'split_check';*/
					
					$totalamountArr = (array)$ci->UniversalModel->getRecords(TABLE_INVOICE,array( 'InvoiceParentID'=> $record['InvoiceParentID']));
					
					foreach($totalamountArr as $totalamount){
					if($totalamount["EntityType"]=='InvoiceTotal'){
					continue;
					}
					$totalAmt += $totalamount["Amount"];
					}
				
				}else{
					$totalAmt = $record["Amount"];
				}
				
				$editHtml="onclick=editInvoice('".base_url()."jobs/editinvoice/".$record['ID']."?from=viewjob','".ucfirst($type)."','".$elementId."','".$record['ID']."',this,'".$record['JobBaseEntityID']."')";
				$href="javascript:void(0);";
				if($record['ParentID']){
					$editHtml="";
					$href=base_url()."payments/index?AccountID=10004.000001&deposit=1&pid=".$record['ParentID'];
				}
				
				$deleteHtml="onclick=deleteInvoicePayment('".$record['ID']."')";
				$printHtml="onclick=pdf_option_invoice('".$record['ID']."')";

				if($notesShown==1){
				$totalNotes = 1;
						if(isset($record['Name']) && $record['Name']!=""){
							$nameEntity = $record['Name'];
						}elseif(isset($record['PersonName']) && $record['PersonName']!=""){
							$nameEntity = $record['PersonName'];
						}elseif(isset($record['ClientName']) && $record['ClientName']!=""){
							$nameEntity = $record['ClientName'];
						}elseif(isset($record['VendorName']) && $record['VendorName']!=""){
							$nameEntity = $record['VendorName'];
						}else {
							$nameEntity = $record['Name'];
						}
						
						
					$NotesPaidHtml="<td class='text-success notesHtmlClone'>".$nameEntity."&nbsp;&nbsp; <a class='nocolor' onclick='getPaymentNote(".$record['ID'].")' href='javascript:void(0);' data-toggle='tooltip' title='".(($record['Note']!="")?$totalNotes:'')."'>".((!empty($record['Note']))?"<span class='counter_note'><label>".$totalNotes."</label></label><img src='".SITE_THEME."default/assets/images/note_icon_job.png' width='30' height='30'/></span>":"")."</a></td>";
				}else{
					$NotesPaidHtml="<td>".$record['Name'].((strpos($record['Amount'], '-') !== false)?"(Refund)":"")."</td>";
				}
				

				$amtdue = $totalAmt - ($record['Tax']+$record['Discount']+$record['Previous_Paid']);
				
				if($amtdue < 0){
					$paymentamt = '$ '.number_format(str_replace('-','',$amtdue),2)*(-1);
				}else{
					$paymentamt = '$ '.number_format(str_replace('-','',$amtdue),2);
				}

				
				/*if(isset($record["transtypename"]) && $record["transtypename"]!=''){
				$paymentamt = '<span class="redtext">$ ('.number_format(str_replace('-','',$record['Amount']),2).') '.$record["transtypename"].'</span>';
				}*/
				
							
				
				$paymentHtml.="<div class=\"row view_job_role_row text-center\" id=\"paymentRec".$record['ID']."\">
				<div class=\"col-xs-33 col-md-13 mob_td_view text-left\">".date('m/d/y',strtotime($record['Date']))."</div>
				<div class=\"col-xs-33 col-md-16 mob_td_view text-left\">".$nameEntity."</div>
				<div class=\"col-xs-33 col-md-24 mob_td_view text-left\" style=\"word-wrap: break-word;\">".$record['Email']."</div>
				<div class=\"col-xs-33 col-md-18 mob_td_view text-left\">".$record['InvoiceNumber']."</div>
				<div class='col-xs-33 col-md-13 mob_td_view text-left' >".$paymentamt."</div>
				<div class=\"col-xs-33 col-md-16 mob_td_view text-center editActionall\">".((check_privileges('edit-client-payment')==true)?
				"<a class='editAction'  title='Edit Invoice' href='".$href."' ".$editHtml."><span class='fa fa-edit table_ico yellow_ico'></span></a>":"")."<input type='hidden' id='paidto_".$elementId."_".$record['ID']."' value='".$record['Name']."'/><input type='hidden' id='account_type_".$elementId."_".$record['ID']."' value='".(($type=='client'?$record['Debit']:$record['Credit']))."'/>".((check_privileges('delete-client-payment')==true)?"<a href='javascript:void(0);' title='Delete Invoice' class='deleteAction' ".$deleteHtml."><span class='fa fa-close table_ico red_ico'></span></a>":"")." <a href='javascript:void(0);' title='Print Invoice' class='deleteAction' ".$printHtml."><span class='fa fa-print table_ico '></span></a></div></div>";
				array_push($paymentArrayIDS,$record['InvoiceNumber']);
			}
			
		}else{
		
					
			$paymentHtml='<tr class="empty_row_payment"><td colspan="5" align="center" class="text-center"><i class="fa fa-plus addAction"></i> Add your first '.$type.' </td></tr>';
		}
		echo $paymentHtml;die;
	}

	/*function getJobViewInvoices($payments,$notesShown,$type,$role, $jobBaseId){
		if(!empty($payments)){
			$ii = 0;						
			$paymentArrayIDS=[];
			foreach($payments as $invoiceData) {

				if(in_array($invoiceData['InvoiceNumber'],$paymentArrayIDS)){
					continue;
				}

				if($record['InvoiceParentID']>0){			
					$totalamountArr = (array)$ci->UniversalModel->getRecords(TABLE_PAYMENT,array( 'InvoiceParentID'=> $record['InvoiceParentID']));					
					foreach($totalamountArr as $totalamount){
						if($totalamount["EntityType"]=='InvoiceTotal'){
						continue;
						}
						$totalAmt += $totalamount["Amount"];
					}			
				}
				
				if($notesShown==1){
				$totalNotes = 1;
						if(isset($record['Name']) && $record['Name']!=""){
							$nameEntity = $record['Name'];
						}elseif(isset($record['PersonName']) && $record['PersonName']!=""){
							$nameEntity = $record['PersonName'];
						}elseif(isset($record['ClientName']) && $record['ClientName']!=""){
							$nameEntity = $record['ClientName'];
						}elseif(isset($record['VendorName']) && $record['VendorName']!=""){
							$nameEntity = $record['VendorName'];
						}else {
							$nameEntity = $record['Name'];
						}
						
						
					$NotesPaidHtml="<td class='text-success notesHtmlClone'>".$nameEntity."&nbsp;&nbsp; <a class='nocolor' onclick='getPaymentNote(".$record['ID'].")' href='javascript:void(0);' data-toggle='tooltip' title='".(($record['Note']!="")?$totalNotes:'')."'>".((!empty($record['Note']))?"<span class='counter_note'><label>".$totalNotes."</label></label><img src='".SITE_THEME."default/assets/images/note_icon_job.png' width='30' height='30'/></span>":"")."</a></td>";
				}else{
					$NotesPaidHtml="<td>".$record['Name'].((strpos($record['Amount'], '-') !== false)?"(Refund)":"")."</td>";
				}
				
				$editHtml="onclick=editInvoice('".base_url()."jobs/editinvoice/".$record['ID']."?from=viewjob','".ucfirst($type)."','".$elementId."','".$record['ID']."',this,'".$record['JobBaseEntityID']."')";
				$href="javascript:void(0);";
				$deleteHtml="onclick=deleteInvoicePayment('".$record['ID']."')";
				$printHtml="onclick=pdf_option_invoice('".$record['ID']."')";
				
				echo '<div class="view_job_role_row text-center"><div class="col-xs-33 col-md-28 mob_th_view text-left">'.$jobEntityAssingName.'</div><div class="col-xs-33 col-md-22 mob_th_view text-left hidden-xs">'.$jobEntityAssingType.'</div>
				<div class="col-xs-33 col-md-27 mob_th_view text-left mobText"><input type="test" style="font-size: 12px !important;" name="jobhour'.$ii.'" id="jobhour'.$ii.'" onblur="updateJobHours(\''.$table_name.'\','.$EntityID.',this.value, this)" onkeyup="updateJobHours(\''.$table_name.'\','.$EntityID.',this.value, this)" value="'.$JobHours.'" > </div>
				<div class="col-xs-33 col-md-23 mob_th_view text-center"> <a class="" title="Edit Crew" href="javascript:void(0)" onclick="edit_crew(`'.$jobData->ID.'`);"><span class="fa fa-edit table_ico yellow_ico"></span></a> <a title="Remove From Job"  class="" href="javascript:void(0)" onclick="delete_crew(`'.$jobData->ID.'`);"><span class="fa fa-close table_ico red_ico"></span></a> </div></div>';
				
				$ii++;
				
			}
		}else{					
			$paymentHtml='<tr class="empty_row_payment"><td colspan="5" align="center" class="text-center"><i class="fa fa-plus addAction"></i> Add your first '.$type.' </td></tr>';
		}
	}*/

	//generate deposit slip right side html with data
	function depositChildPaymentHtml($cash,$lessCash,$childPayments){
	
		$childPaymentsHtml='';
		$childPaymentsHtml.='<div class="deposit_slip_right_row">
			  <div class="deposit_slip_right_row_cell col-xs-40">
				<label>CASH</label>
			  </div>
			  <div class="deposit_slip_right_row_cell col-xs-60 deposit_slip_right_cash"><input type="text" class="curMask" id="depositSlipCash" value="'.$cash[0]['Amount'].'"/> </div><input type="hidden" id="hiddendepositSlipCash" value="'.$cash[0]['ID'].'"/></div>';
		if(!empty($childPayments)){
			$paymentSubtotal=0;
			$paymentSubtotals=0;
			if(!empty($cash[0]['Amount'])){
				$paymentSubtotals+=$cash[0]['Amount'];
			}
			$paymentLessCashTotal=$sumCashBackpayment;
			$paymenttotal=0;
			
			foreach($childPayments as $payment){
				/*-----------FROM----------------*/
				if($payment['PeopleName']!=null){
					$FromName = $payment['PeopleName'];
				}elseif($payment['VendorName']!=null){
					$FromName = $payment['VendorName'];
				}elseif($payment['ClientName']!=null){
					$FromName = $payment['ClientName'];
				}elseif($payment['miscellaneousName']!=null){
					$FromName = $payment['miscellaneousName'];
				}else{
					$FromName = '';
				}
				if($payment['PaymentID']==$cash[0]['ID'] || $payment['PaymentID']==$lessCash[0]['ID']){
					continue;
				}
				/*	
					@Developer: Ahan
					@Method: payment_helper.php
					@Params: 
					@Creation Date: 11/13/2018
					@Description: change search icon to hard hat.
				*/
				$childPaymentsHtml.='<div class="deposit_slip_right_row deposit_slip_right_checks">
				  <div class="deposit_slip_right_row_cell col-xs-40">'.$FromName.'</div>
				  <div class="deposit_slip_right_row_cell col-xs-60 undeposit_checks_amount">'.number_format($payment['Amount'],2).'<div class="circle_icons"> <a style="display:blank;opacity:1;" title="" href="'.site_url('view-job/'.$payment['JobBaseID']).'" >
				  
				  <img class="view_job_img" src="https://jobcapper.com//themes/default/assets/images/30x30.jpg" width="30" height="30"></a>
				  
				  </a> <a class="table_ico fa fa-close red_ico row-deposited" title="" href="javascript:void(0);" onclick="deletedUndepositPayment(this,'.$payment['PaymentID'].');"></a> </div></div>
				<input type="hidden" id="hiddenJobNumber" value="'.$payment['JobPreset'].'-'.$payment['JobNumber'].'"/>
					<input type="hidden" id="hiddenActionId" value="'.$payment['PaymentID'].'"/>
					<input type="hidden" id="hiddenJobDate" value="'.date("m/d/Y",strtotime($payment['Date'])).'"/></div>';
				$paymentSubtotal+=$payment['Amount'];
				$paymentSubtotals+=$payment['Amount'];
			}
			$paymentSubtotal=$paymentSubtotals;
			$paymenttotal=((float)$paymentSubtotals)-abs((float)$lessCash[0]['Amount']);
			$childPaymentsHtml.='<input type="hidden" id="hiddenPaymentIds" value=""/><input type="hidden" id="newPaymentIds" value=""/>
				<input type="hidden" id="hiddenPaymentTotal" value="'.$paymentSubtotal.'"/><div class="deposit_slip_right_row"><div class="deposit_slip_right_row_cell col-xs-40"><label></label></div><div class="deposit_slip_right_row_cell col-xs-60"> </div></div><div class="deposit_slip_right_row"><div class="deposit_slip_right_row_cell col-xs-40"><label>Subtotal</label></div><div class="deposit_slip_right_row_cell col-xs-60" id="depositSlipSubTotal">'.number_format($paymentSubtotal,2).'</div></div><div class="deposit_slip_right_row"><div class="deposit_slip_right_row_cell col-xs-40"><label>Less Cash</label></div><div class="deposit_slip_right_row_cell col-xs-60"><input type="text" class="curMask" id="depositSlipLessCash" value="'.$lessCash[0]['Amount'].'"/></div></div><input type="hidden" id="hiddendepositSlipLessCash" value="'.$lessCash[0]['ID'].'"/><div class="deposit_slip_right_row"><div class="deposit_slip_right_row_cell col-xs-40 total"><label class="">TOTAL</label></div><div class="deposit_slip_right_row_cell col-xs-60"><strong id="undeposit_total_amount">'.number_format($paymenttotal,2).'</strong></div></div><div class="col-md-50 col-sm-100 col-xs-100 text-right top-margin"><a class="btn greenbtn smallbtn btn-action" href="javascript:void(0);" onclick="makeDepositEdit('.$payment['ParentID'].');">Save Deposit</a>&nbsp;&nbsp;<a class="btn greenbtn smallbtn btn-action" href="javascript:void(0);" onclick="resetUndeposit();">Cancel</a></div>';
		}
		return $childPaymentsHtml;
	}

	//generate default payments deposit and html
	function depositDefaultPayments($defaultPayments){
		$defaultPaymentsHtml='';
		$defaultPaymentsHtml.='<div class="deposit_slip_right_row">
			  <div class="deposit_slip_right_row_cell col-xs-40">
				<label>CASH</label>
			  </div>
			  <div class="deposit_slip_right_row_cell col-xs-60"><input type="text" class="curMask" id="depositSlipCash" value="0.00"/> </div><input type="hidden" id="hiddendepositSlipCash" value=""/></div>';

		if(!empty($defaultPayments)){
			$paymentSubtotal=0;
			$paymentLessCashTotal=$sumCashBackpayment;
			$paymenttotal=0;
			foreach($defaultPayments as $payment){
				/*-----------FROM----------------*/
				if($payment['PeopleName']!=null){
					$FromName = $payment['PeopleName'];
				}elseif($payment['VendorName']!=null){
					$FromName = $payment['VendorName'];
				}elseif($payment['ClientName']!=null){
					$FromName = $payment['ClientName'];
				}elseif($payment['miscellaneousName']!=null){
					$FromName = $payment['miscellaneousName'];
				}else{
					$FromName = '';
				}
				$defaultPaymentsHtml.='<div class="deposit_slip_right_row">
				  <div class="deposit_slip_right_row_cell col-xs-40">'.$FromName.'</div>
				  <div class="deposit_slip_right_row_cell col-xs-60">$'.number_format($payment['Amount'],2).'<div class="circle_icons"> <a class="table_ico fa fa-search green_ico" title="" href="javascript:void(0);" onclick="getDepositLeft(this,'.$payment['PaymentID'].')"></a> <a class="table_ico fa fa-close red_ico" title="" href="javascript:void(0);" onclick="deletedUndepositPayment(this,'.$payment['PaymentID'].');"></a> </div></div>
				</div>';
				$paymentSubtotal+=$payment['Amount'];
			}
			$paymenttotal=(float)$paymentSubtotal;
			$defaultPaymentsHtml.='<input type="hidden" id="hiddenPaymentIds" value=""/>
				<input type="hidden" id="hiddenPaymentTotal" value="'.$paymentSubtotal.'"/><div class="deposit_slip_right_row"><div class="deposit_slip_right_row_cell col-xs-40"><label></label></div><div class="deposit_slip_right_row_cell col-xs-60"> </div></div><div class="deposit_slip_right_row"><div class="deposit_slip_right_row_cell col-xs-40"><label>Subtotal</label></div><div class="deposit_slip_right_row_cell col-xs-60" id="depositSlipSubTotal">'.number_format($paymentSubtotal,2).'</div></div><div class="deposit_slip_right_row"><div class="deposit_slip_right_row_cell col-xs-40"><label>Less Cash</label></div><div class="deposit_slip_right_row_cell col-xs-60"><input type="text" class="curMask" id="depositSlipLessCash" value="0.00"/></div></div><input type="hidden" id="hiddendepositSlipLessCash" value=""/><div class="deposit_slip_right_row"><div class="deposit_slip_right_row_cell col-xs-40 total"><label class="">TOTAL</label></div><div class="deposit_slip_right_row_cell col-xs-60"><strong id="undeposit_total_amount">'.number_format($paymenttotal,2).'</strong></div></div><div class="col-md-50 col-sm-100 col-xs-100 text-right top-margin"><a class="btn greenbtn smallbtn btn-action" href="javascript:void(0);" onclick="makeUndepositSubmission();">Make Deposit</a>&nbsp;&nbsp;<a class="btn greenbtn smallbtn btn-action" href="javascript:void(0);" onclick="resetUndeposit();">Reset</a></div>';
		}else{
			$defaultPaymentsHtml.='<div class="deposit_slip_right_row"><input type="hidden" value="" id="hiddenPaymentIds"><input type="hidden" value="" id="hiddenPaymentTotal"><div class="deposit_slip_right_row"><div class="deposit_slip_right_row_cell col-xs-40"><label></label></div><div class="deposit_slip_right_row_cell col-xs-60"> </div></div><div class="deposit_slip_right_row"><div class="deposit_slip_right_row_cell col-xs-40">
            <label>Subtotal</label></div><div id="depositSlipSubTotal" class="deposit_slip_right_row_cell col-xs-60">0.00</div></div><div class="deposit_slip_right_row"><div class="deposit_slip_right_row_cell col-xs-40"><label>Less Cash</label></div><div class="deposit_slip_right_row_cell col-xs-60"><input type="text" value="0.00" id="depositSlipLessCash" class="curMask deposit_reset_amount"></div></div><div class="deposit_slip_right_row"><div class="deposit_slip_right_row_cell col-xs-40 total"><label class="">TOTAL</label></div><div class="deposit_slip_right_row_cell col-xs-60"><strong id="undeposit_total_amount">0.00</strong> </div></div>';
		}
		return $defaultPaymentsHtml;
	}

	/**
	* Function Name -  getAccountListType()
	* Function Description - get accountList according to type
	*/
	function getAccountListType($type,$category=''){
		//echo $account_id;
		//die;
		$ci = get_instance();
		$ci->db->where_in('Type',$type);
		(($category=='')?$ci->db->where(array('CompanyID'=>$ci->session->userdata('CompanyID'))):$ci->db->where(array('CompanyID'=>$ci->session->userdata('CompanyID'),'Category'=>$category)));
		$query=$ci->db->get(TABLE_ACCOUNT);
		$accountHtml='<option value=""></option>';
		if($query->num_rows()>0){
			$accounts=$query->result_object();

			foreach($accounts as $account){
				$accountHtml.='<option jtype="jobCapperAccountType'.$account->ID.'" class="jobCapperAccountType'.$account->ID.'" value="'.$account->Number.'">'.$account->Name.'</option>';
			}
			//$accountHtml .= $account_id;
			return $accountHtml;
		}
	}

	/**
	* Function Name -  getAccountListTypeBalance()
	* Function Description - get accountList according to type with balances
	*/
	
	
	/* function getAccountListTypeBalance($type,$category='',$accountID = ''){
		if(isset($_GET['AccountID'])) {
		$accountID = $_GET['AccountID'];
		}
		$ci = get_instance();
		$ci->db->where_in('Type',$type);
		(($category=='')?$ci->db->where(array('CompanyID'=>$ci->session->userdata('CompanyID'),'DeletedBy'=>NULL)):$ci->db->where(array('CompanyID'=>$ci->session->userdata('CompanyID'),'Category'=>$category,'DeletedBy'=>NULL)));
		$query=$ci->db->get(TABLE_ACCOUNT);
		$accountHtml='';
		if($query->num_rows()>0){
			$accounts=$query->result_object();
			$accountHtml.='<option class="withclientpayment withclientselectoption" selected="selected" value="">Select Account</option>';
			foreach($accounts as $account){
				
			if(!empty($payments)){
			$paymentArray=array();
			
			foreach($payments as $payment){
				if(!empty($payment)){
					$paymentArray[$payment['PaymentID']]=$payment;
				}
			}
			if($paymentArray){
				foreach($paymentArray as $key=>$val){
					$paymentss[]=$val;
				}
			}
		}
				
				
				$accountBalanceVal=getAccountBalances($account->Number,$account->Type);
				$accountBalance=($accountBalanceVal)?$accountBalanceVal:'$0.00';
				
				$accountBalance=($accountBalance<0)?str_replace("-","- $",$accountBalance):"$".$accountBalance;
				$selectedAccount = '';
				if($account->Number  == $accountID) {
					$selectedAccount = 'selected="selected"';
				}
				
				if(isset($_GET["entityid"]) &&  $_GET["entityid"]!='' &&  trim($account->Name)  == PAYABLEAC){
					$selectedAccount = 'selected="selected"';
				}
				
				
				$accountHtml.='<option class="withclientpayment" jtype="jobCapperAccountType'.$account->ID.'" class="jobCapperAccountType'.$account->ID.'" value="'.$account->Number.'" '.$selectedAccount.'>'.$account->Name.' ('.$accountBalance.')</option>';
			}
			return $accountHtml;
		}
	} */
	
	/**
	* Function Name -  getAccountListTypeBalance()
	* Function Description - get accountList according to type with balances
	*/
	/*
		inner method of getAccountCategoryList for generating table
		html according to category
	*/
	
	
	function profitLossAmount($page=''){
	
		$ci=get_instance();
		$ci->load->model('PaymentModel');
		$accounts=$ci->PaymentModel->getAllAccounts();
		
		/*if dates are not posted*/
		
		$currentDate = new DateTime('now');
		$prevYearDate = $currentDate->modify('-1 year')->format('m-d-Y');
		$condition['report_from']=$prevYearDate;
		$condition['report_to']=date('m-d-Y');
		
		$accountCat=array();
		if(!empty($accounts)){
			
			foreach($accounts as $account){
				if($account['Type']=='Expenses' || $account['Type']=='COGS'){
					$id = $account['AccountID'];
					$type = $account['Type'];
					//$Balance=$ci->PaymentModel->getAccountBalance('', $id, $type, $condition);
					$totalRecords = $ci->PaymentModel->getPayments('','','', null, $id);
					$Balance = $ci->PaymentModel->getPaymentAmount($totalRecords);
					$account['Balance']=$Balance;
					
					if(abs($Balance)==0){
						$account['Balance']='0.00';
					}
					//$accountCat[$account['Type']][]=$account;
					$accountCat[$account['Type']]["Amount"]+=$Balance;
				}
				

			}
			//$accountCat[$account['Type']]["Amount"]=$account;
			
		}
		
		if($page=='account_list'){
		$condition = array();
		}
		
		$businessIncomeData=$ci->PaymentModel->getSumBusinnessIncome($condition);
		$otherIncomeData=$ci->PaymentModel->getSumOtherIncome($condition);
		
		
		//pr($accountCat);
		
		$ExpensesAmount = isset($accountCat["Expenses"]["Amount"])?$accountCat["Expenses"]["Amount"]:0;
		$COGSAmount = isset($accountCat["COGS"]["Amount"])?$accountCat["COGS"]["Amount"]:0;
		
		$profitloss = $businessIncomeData-$ExpensesAmount-$COGSAmount;
		return $profitloss;
		
	}
	
	
	
	
	/**
	* Function Name -  getAccountListTypeBalance()
	* Function Description - get accountList according to type with balances
	*/
	function getAccountListTypeBalance($type, $category='', $accountID = '', $page = '' ){
	
		if(isset($_GET['AccountID'])) {
		$accountID = $_GET['AccountID'];
		}
		
		$ci = get_instance();
		$ci->load->model('PaymentModel');
		
		$accountHtml='';
		$accounts = $ci->PaymentModel->getAccountsByType($type, $category);
	
		if(!empty($accounts)){
			
			$accountHtml.='<option class="withclientpayment withclientselectoption" selected="selected" value="">Select Account</option>';
			foreach($accounts as $account){
				$account = (object)$account;
				
				$selectedAccount = '';
				if($account->Number  == $accountID && $page=='') {
					$selectedAccount = 'selected="selected"';
				}
				
				if(isset($_GET["entityid"]) &&  $_GET["entityid"]!='' &&  trim($account->Name)  == PAYABLEAC && $page==''){
					$selectedAccount = 'selected="selected"';
				}
				$accountBalance=($account->balance)?$account->balance:'0.00';
				$accountBalance=($accountBalance<0)?str_replace("-","- $",$accountBalance):"$".$accountBalance;
				
				$accountHtml.='<option class="withclientpayment" jtype="jobCapperAccountType'.$account->ID.'" class="jobCapperAccountType'.$account->ID.'" value="'.$account->Number.'" '.$selectedAccount.'>'.$account->Name.' ('.$accountBalance.')</option>';
			}
			return $accountHtml;
		}
	}

	/**
	* Function Name -  getAccountBalances()
	* Function Description - get accounts balances
	*/
	function getAccountBalances($accountID='',$type=''){
		if($_GET['debug']==1){
			$creditBalance=getAccountCreditDebit('Credit',$accountID);
			$debitBalance=getAccountCreditDebit('Debit',$accountID);
		}
		$creditBalance=getAccountCreditDebit('Credit',$accountID);
		$debitBalance=getAccountCreditDebit('Debit',$accountID);
		
		
		
		
			if(!empty($creditBalance) || !empty($debitBalance)){
				switch($type){
					case 'Expenses':
					case 'Asset':

						if(!empty($debitBalance) && !empty($creditBalance)){
							return $debitBalance+$creditBalance;
							
							
						}else if(!empty($debitBalance) && empty($creditBalance)){
							return $debitBalance;
						}else{
							return "-".abs($creditBalance);
						}
					break;
					default:
						if(!empty($debitBalance) && !empty($creditBalance)){
							return $creditBalance-$debitBalance;
						}else if(!empty($debitBalance) && empty($creditBalance)){
							return "-".abs($debitBalance);
						}else{
							return $creditBalance;
						}
					break;

				}
			}else{
				return '0.00';
			}
	}
	
	
	/**
	* Function Name - getAccountCreditDebit()
	* Function Description  -   get sum for accountID in payments
	*/
	function getAccountCreditDebit($type,$id){
		$ci = get_instance();
		
		
		
		$ci->db->select_sum('Amount');

		$query=$ci->db->get_where('payment',array($type=>$id,'DeletedBy'=>NULL,'LocationID'=>$ci->session->userdata('CompanyID'),'EntityType !='=>'ExpTotal'));
		
		
		//echo $ci->db->last_query();die;
		$result=$query->row_array();
		if($result['Amount']!=NULL){
			return $result['Amount'];
		}else{
			return false;
		}
	}
	
	
	

	/**
	* Function Name - getUndepositFundsAccount()
	* Function Description  -   get undeposit funds account number for currect company
	*/
	function getUndepositFundsAccount(){
		$ci = get_instance();
		$query=$ci->db->get_where('account',array('Name'=>'Undeposited Funds','CompanyID'=>$ci->session->userdata('CompanyID')));
		$result=$query->row();
		if($result->Number){
			return $result->Number;
		}else{
			return false;
		}
	}
	
	/**
	* Function Name - getAllCategory()
	* Function Description  -   get all category of current location
	*/
	function getAllCategory(){
		$ci = get_instance();
		$ignore = array('Expenses','Accounts Receivable','COGS','Fixed Asset','Inventory','Invoices','Undeposited Funds', 'Accounts Recievable', 'Capital', 'Income');
		$ci->db->where_not_in('Category', $ignore);
		 $ci->db->group_by('Category'); 
		$query=$ci->db->get_where('account',array('CompanyID'=>$ci->session->userdata('CompanyID')));
		if($_GET['debug']==1){
			//echo $ci->db->last_query();die;
		}
		$accountCategoryHtml='<option value="">Select Category</option>';
		if($query->num_rows()>0){
			foreach($query->result_object() as $category){ 
				$accountCategoryHtml.='<option class="addAccountCategory_'.$category->Type.'" value="'.$category->Category.'">'.$category->Category.'</option>';
			}
			return $accountCategoryHtml;
		}else{
			return false;
		}
	}


	/*
		Convert amount into words
	*/
	function convert_number_to_words($num) {

		$decones = array(
            '01' => "One",
            '02' => "Two",
            '03' => "Three",
            '04' => "Four",
            '05' => "Five",
            '06' => "Six",
            '07' => "Seven",
            '08' => "Eight",
            '09' => "Nine",
            10 => "Ten",
            11 => "Eleven",
            12 => "Twelve",
            13 => "Thirteen",
            14 => "Fourteen",
            15 => "Fifteen",
            16 => "Sixteen",
            17 => "Seventeen",
            18 => "Eighteen",
            19 => "Nineteen"
            );
$ones = array(
            0 => " ",
            1 => "One",
            2 => "Two",
            3 => "Three",
            4 => "Four",
            5 => "Five",
            6 => "Six",
            7 => "Seven",
            8 => "Eight",
            9 => "Nine",
            10 => "Ten",
            11 => "Eleven",
            12 => "Twelve",
            13 => "Thirteen",
            14 => "Fourteen",
            15 => "Fifteen",
            16 => "Sixteen",
            17 => "Seventeen",
            18 => "Eighteen",
            19 => "Nineteen"
            );
$tens = array(
            0 => "",
            2 => "Twenty",
            3 => "Thirty",
            4 => "Forty",
            5 => "Fifty",
            6 => "Sixty",
            7 => "Seventy",
            8 => "Eighty",
            9 => "Ninety"
            );
$hundreds = array(
            "Hundred",
            "Thousand",
            "Million",
            "Billion",
            "Trillion",
            "Quadrillion"
            ); //limit t quadrillion
$num = number_format($num,2,".",",");
$num_arr = explode(".",$num);
$wholenum = $num_arr[0];
$decnum = $num_arr[1];
$whole_arr = array_reverse(explode(",",$wholenum));
krsort($whole_arr);
$rettxt = "";
foreach($whole_arr as $key => $i){
    if($i < 20){
        $rettxt .= $ones[$i];
    }
    elseif($i < 100){
        $rettxt .= $tens[substr($i,0,1)];
        $rettxt .= " ".$ones[substr($i,1,1)];
    }
    else{
        $rettxt .= $ones[substr($i,0,1)]." ".$hundreds[0];
        $rettxt .= " ".$tens[substr($i,1,1)];
        $rettxt .= " ".$ones[substr($i,2,1)];
    }
    if($key > 0){
        $rettxt .= " ".$hundreds[$key]." ";
    }

}
$rettxt = $rettxt." Dollars";

if($decnum > 0){
    $rettxt .= " and ";
    if($decnum < 20){
        $rettxt .= $decones[$decnum];
    }
    elseif($decnum < 100){
        $rettxt .= $tens[substr($decnum,0,1)];
        $rettxt .= " ".$ones[substr($decnum,1,1)];
    }
    $rettxt = $rettxt." Cents";
}
return $rettxt;
	}
	
	/*
@Developer:-Jasmaninder Singh
@Method:-numberFormat
@Params:-$numberFormat()
@Creation Date:-20-July-2016
@Description:-This method will generate number in proper format
*/
function numberFormat($number){
	return "$".number_format($number,2,'.',',');
}


	
	

	/**
	* Function Name - getUndepositFundsAccount()
	* Function Description  -   get undeposit funds account number for currect company
	*/
	function getfirstPaymentAccount($AccountID = null, $companyID = null){
		// echo $comp
		// $companyID=$this->session->userdata('CompanyID');
		// $accountInfo=$this->UniversalModel->getRecords(TABLE_ACCOUNT,array('Number'=>$AccountID,'CompanyID'=>$companyID))[0];
		// $firstPaymentAccount=$this->PaymentModel->getFirstPaymentAccount($companyID,$AccountID,$accountInfo['Type']);

		$ci = get_instance();
		$query=$ci->db->get_where('payment',array('Debit'=> $AccountID, 'LocationID'=>$companyID), 1);
		$result=$query->row();
		// pr($result); die;
		if($result){
			return $result;
		}else{
			return false;
		}
	}

	/**
	* Function Name - getUndepositFundsAccount()
	* Function Description  -   get undeposit funds account number for currect company
	*/
	function getfirstPaymentAccountLedger($AccountID = null, $companyID = null){
		// echo $comp
		// $companyID=$this->session->userdata('CompanyID');
		// $accountInfo=$this->UniversalModel->getRecords(TABLE_ACCOUNT,array('Number'=>$AccountID,'CompanyID'=>$companyID))[0];
		// $firstPaymentAccount=$this->PaymentModel->getFirstPaymentAccount($companyID,$AccountID,$accountInfo['Type']);

		$ci = get_instance();
		$query=$ci->db->get_where('account',array('Number'=> $AccountID, 'CompanyID'=>$companyID), 1);
		$result=$query->row();
		// pr($result); die;
		if($result){
			switch($result->Type){
				case 'Asset':
				$ci->db->select('*');
				$ci->db->from(TABLE_PAYMENT);
				$ci->db->where(array('Debit'=>$AccountID,'LocationID'=>$companyID));
				$ci->db->order_by('ID');
				$ci->db->limit(1);
				$query=$ci->db->get();
				
				break;
				case 'Liability':
				$ci->db->select('*');
				$ci->db->from(TABLE_PAYMENT);
				$ci->db->where(array('Credit'=>$AccountID,'LocationID'=>$companyID));
				$ci->db->order_by('ID');
				$ci->db->limit(1);
				$query=$ci->db->get();
				break;
			}
			if ($query) {
				return $query->row();
			} else{
				return false;
			}
		}else{
			return false;
		}
	}
