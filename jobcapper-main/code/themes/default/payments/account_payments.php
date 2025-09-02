<?php 
	if(check_privileges('payments')==true){
		if(isset($paymentRecords) && $paymentRecords!="") { 
			$BalanceAmount = $currentBalanceAmount;
			$counterPayment = 1;
			foreach($paymentRecords as $record){
				if($record['PeopleName']!=null){
					$FromNameLink = site_url('people/view')."/".$record['PersonID'];
					$FromName = $record['PeopleName'];	
				}elseif($record['VendorName']!=null){
					$FromNameLink = site_url('vendor/view')."/".$record['VendorID'];
					$FromName = $record['VendorName'];
				}elseif($record['ClientName']!=null){
					$FromNameLink = site_url('client/view')."/".$record['ClientID'];
					$FromName = $record['ClientName'];
				}elseif($record['miscellaneousName']!=null){
					$FromNameLink= '';
					$FromName = $record['miscellaneousName'];
				}else{
					$FromNameLink = '';
					$FromName = '';
				}				
				if($record['EntityType'] == PAYMENT_ENTITY_TYPE_SALESPERSON){
					$CompanyRole= COMPANY_ROLE_SALEPERSON;
				}elseif($record['EntityType'] == PAYMENT_ENTITY_TYPE_SALESPERSON){
					$CompanyRole= COMPANY_ROLE_MANAGER;
				}elseif($record['EntityType'] == PAYMENT_ENTITY_TYPE_SUBCONTRACTOR){
					$CompanyRole= COMPANY_ROLE_SUBCONTRACTOR;
				}elseif($record['EntityType'] == PAYMENT_ENTITY_TYPE_INSURENCE_ADJUSTOR){
					$CompanyRole= COMPANY_ROLE_INSURANCEADJUSTER;
				}elseif($record['EntityType'] == PAYMENT_ENTITY_TYPE_VENDOR){
					$CompanyRole= ROLE_VENDOR;
				}elseif($record['EntityType'] == PAYMENT_ENTITY_TYPE_MISCELLAENOUS){
					$CompanyRole= ROLE_MISCELLANEOUS;				
				}elseif($record['EntityType'] == PAYMENT_ENTITY_TYPE_CLIENT){
					$CompanyRole= ROLE_CLIENT;
				}else {
					$CompanyRole = '';				
				}
			?>
				<tr>
					<td>
						<input type="checkbox" name="payment_data[]" class="checkboxInner" value="<?php echo $record['PaymentID'] ?>">
					</td>
					<td class="text-success" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>" >
						<?php  echo mdate($this->config->item('dateFormatString'),strtotime($record['Date'])); ?>
					</td>
					<td scope="row" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>">
						<?php echo $record['PaymentCategoryName'] ?>
					</td>
					<td scope="row" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>">
						<?php 
							if($record['EntityType']!='DEP'){ 
								echo $FromName;
							}else{ 
								echo 'Deposited'; 
							} ?>
					</td>
					<td scope="row" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>">
						<?php echo $record['CheckNum'] ?>
					</td>
					<td class="text-success" ><?php if($record['JobBaseID']!="" && $record['JobBaseID']!=NULL) { ?>
						<a href="<?php echo site_url('view-job/'.$record['JobBaseID']);?>" target="_blank"> <?php echo $record['JobPreset']."-".$record['JobNumber'];?></a> <?php } ?>
					</td>
					<td>
						<?php echo @$record['JobClientName']?>
					</td>
					<td scope="row" class="text_align_right" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>">
						<?php echo "<font>$ ".number_format($record['Amount'],2)."</font>";?>
					</td>
				<?php if($showBalanceCheck == true){ ?>
					<td scope="row"  class="text_align_right" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>"><?php
						echo "<strong>$".number_format($BalanceAmount,2)."</strong>"; ?>
					</td><?php 
				} ?>
				<td style="vertical-align: middle;text-align:right;" class="text-muted force_right jobCapperPayment_<?php echo $record['PaymentID'];?>"><?php 
				if($record['JobBaseID']!="" && $record['JobBaseID']!=NULL) { ?>
					<a href="<?php echo site_url('view-job/'.$record['JobBaseID']);?>" class="" title="view job"><i class="table_ico fa fa-search green_ico" title="view job"></i></a><?php } ?><?php 
					if(check_privileges('edit-payment')==true){ 
						if($record['EntityType']=='DEP'){ ?>
							<a  href="#"  onclick="makeDepositOptionEdit('<?php echo $record['PaymentID'];?>')" id="row_modal_1"  class="open-AddDialog editAction" data-id="<?php echo $record['PaymentID'];?>" data-toggle="modal" data-target="#ajax_payment_form" title='Edit Payment '> <i class="fa fa-edit table_ico yellow_ico" title="Edit"></i> </a><?php 
						}else{ ?>
							<a  href="#"  onclick="edit_payment_section('<?php echo $record['PaymentID'];?>')" id="row_modal_1"  class="open-AddDialog editAction" data-id="<?php echo $record['PaymentID'];?>" data-toggle="modal" data-target="#ajax_payment_form" title='Edit Payment '> <i class="fa fa-edit table_ico yellow_ico" title="Edit"></i> </a><?php 
						} ?><?php 
					}	  
					if(check_privileges('delete-payment')==true){ ?>
						<a class="deleteAction" href="<?php echo site_url('payments/delete/'.$record['PaymentID']);?>" onclick="return deletePayment();"><i class="fa fa-close table_ico red_ico"  title="Delete"></i></a><?php 
					}?>
				</td>
			</tr><?php 
					$BalanceAmount = $BalanceAmount-$record['Amount'];?><?php
				$counterPayment++;
			} 
		} else { ?>
			<tr>
				<td    class="text-success" colspan="10" align="center" style="text-align:center">No Records found in database </td>
			</tr><?php 
			} 
	} else { ?>
		<tr>
			<td    class="text-success" colspan="10" align="center" style="text-align:center">you have not permission of payment list. please contact to administrator. </td>
		</tr><?php 
	} if(!isset($_GET['client_job']) || !isset($_GET['client'])) { ?>
		<tr id="lastPaymentSectionRow" class="payment_diff_row">
			<td colspan="7"></td>
			<td class="text-success text_align_right"  align="center" style="text-align:left"><strong id="bottom_balance">$<?php echo number_format($previousBalanceAmount,2);?></strong></td>
			<td colspan="2"></td>
		</tr><?php 
		} ?>