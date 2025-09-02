<?php 
	
	if(strstr($_SERVER["HTTP_HOST"],'192.168.5.130')){
		include($_SERVER["DOCUMENT_ROOT"].'/jobcapper/themes/default/jobs/paymentSlideJs.php');
		
		}else{
		include($_SERVER["DOCUMENT_ROOT"].'/themes/default/jobs/paymentSlideJs.php');
		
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
<script type="text/javascript">	
	var MAINPAGENAME = 'finance';
	$(document).ready(function() {
		$("#top_balance").html($("#bottom_balance").html());	
		$('[data-toggle="tooltip"]').tooltip(); 
		$(function(){
			
			$(".paymentListTable td").click(function(){
				var cid = $(this).attr('id');	 
				if(cid!="" && cid!=undefined) {
					window.location='<?php echo site_url('view-payment/');?>'+'/'+cid;
				}
			});
		})
		$(function() {
			$("#start_date").datepicker();
			$( "#start_date" ).datepicker( "option", "dateFormat", "mm/dd/y" );
			$("#end_date").datepicker();
			$( "#end_date" ).datepicker( "option", "dateFormat", "mm/dd/y" );
			$("#payment_date_edit").datepicker();
			$( "#payment_date_edit" ).datepicker( "option", "dateFormat", "mm/dd/y" );
			// Bottom Search Box
			
			$("#start_date_bottom").datepicker();
			$( "#start_date_bottom" ).datepicker( "option", "dateFormat", "mm/dd/y" );
			$("#end_date_bottom").datepicker();
			$( "#end_date_bottom" ).datepicker( "option", "dateFormat", "mm/dd/y" );
		});
		$(function(){ 
			var showSearch = '<?php echo $showSearchForm;?>';
			if(showSearch==1){
				$( "#SearchFormArea" ).show();
				$( ".advance-search" ).hide();
				}else{
				$( "#SearchFormArea" ).hide(); 
			}
			
			$( "#SearchFormShow, .shprc" ).click(function() {
				
				$( "#SearchFormArea" ).slideToggle( "slow" );	
				$( ".advance-search" ).slideToggle("slow" );			
			});
			
			$( "#SearchFormHide, .shprc,.SearchCancel" ).click(function() {
				$( "#SearchFormArea" ).slideToggle( "slow" );			
				if(showSearch==0){
					$( ".advance-search" ).slideToggle("slow" );
					}else{
					$( ".advance-search" ).slideDown();
				}		
			});
			
			
			//Bottom Search Form 
			
			var showSearchBottom = '<?php echo $showSearchFormBottom;?>';
			if(showSearchBottom==1){
				$( "#SearchFormAreaBottom" ).show();
				$( ".advance-search-bottom" ).hide();
				}else{
				$( "#SearchFormAreaBottom" ).hide(); 
			}
			
			$( "#SearchFormShowBottom,.SearchFormShowBottom" ).click(function() {
				
				$( "#SearchFormAreaBottom,.SearchFormShowBottom" ).slideToggle( "slow" );
				
				$( ".advance-search-bottom" ).slideToggle("slow" );
				$('html,body').animate({
				scrollTop: $("#SearchFormBottom,.SearchFormBottom").offset().top},
				'slow');
				
			});
			
			$( "#SearchFormHideBottom,.SearchFormHideBottom .shprc,.SearchCancelBottom" ).click(function() {
				$( "#SearchFormAreaBottom,.SearchFormHideBottom" ).slideToggle( "slow" );	
				if(showSearchBottom==0){
					$( ".advance-search-bottom" ).slideToggle("slow" );				
					}else{
					$( ".advance-search-bottom" ).slideDown();
				}
			});
			//End Search Bottom Form
			
			// AutoComplete Job Name
			$('.job_name').autocomplete({
				
				source: function( request, response ) {
					$.ajax({
						url : '<?php echo site_url('jobs/autocomplete');?>',
						dataType: "json",
						method: 'post',
						data: {
							job_name: request.term,
							
						},
						success: function( data ) {
							response( $.map( data, function( item ) {
								//alert(item.FirstName)
								//var code = item.split("|");
								return {
									label: item.Name  ,
									value: item.Name ,
									data : item
								}
							}));
						}
					});
				},
				autoFocus: true,	      	
				minLength: 0,
				select: function( event, ui ) {	
					$('.job_no').val(ui.item.data.JobNumber);		
				}		      	
			});
			
			$.widget( "custom.catcomplete", $.ui.autocomplete, {
				
				_create: function() {
					this._super();
					this.widget().menu( "option", "items", "> :not(.ui-autocomplete-category)" );
				},
				
				_resizeMenu: function() {
					// this.menu.element.outerWidth(470).outerHeight(300);
				},
				
				_renderMenu: function( ul, items ) {
					
					var that = this,
					currentCategory = "";
					
					$.each( items, function( index, item ) {
						
						item.category =  item.data.category;
						var li;
						if ( item.category != currentCategory ) {
							ul.append( "<li class='ui-autocomplete-category " + item.category + "'>" + item.category + "</li>" );
							currentCategory = item.category;
						}
						
						li = that._renderItemData( ul, item );
						
						if ( item.category ) {
							li.attr( "aria-label", item.category + " : " + item.label );
						}
					});
				},
				
				_renderItem: function( ul, item ) {
					return $( "<li>" )
					.addClass(item.category)
					.attr( "data-value", item.value )
					.append( $( "<a>" ).text( item.label ) )
					.appendTo( ul );
				}
			});
			$('.entity_name').catcomplete({
				
				source: function( request, response ) {
					$.ajax({
						url : '<?php echo site_url('payments/entity_autocomplete');?>',
						dataType: "json",
						method: 'post',
						data: {
							entity_name: request.term,
							
						},
						success: function( data ) {
							
							response( $.map( data, function( item ) {
								//alert(item.FirstName)
								//var code = item.split("|");
								return {
									label: item.label  ,
									value: item.label ,
									data : item
								}
							}));
						}
					});
				},
				autoFocus: true,	      	
				minLength: 0,
				select: function( event, ui ) {	
					$('.entity_id').val(ui.item.data.EntityID);		
				},
				create: function () {
					//$(this).autocomplete(".entity_name", '');
				},
				change: function (event, ui) {
					if (ui.item === null) {              
						$('#entity_id').val('');
					}
				}
				
			});
			
			
			// End Job Name Autocomplete
			
			
			// AutoComplete Reciepent
			$('.reciepent').autocomplete({
				
				source: function( request, response ) {
					$.ajax({
						url : '<?php echo site_url('payments/autocomplete');?>',
						dataType: "json",
						method: 'post',
						data: {
							recipent_name: request.term,
							
						},
						success: function( data ) {
							response( $.map( data, function( item ) {
								//alert(item.FirstName)
								//var code = item.split("|");
								return {
									label: item.Name  ,
									value: item.Name ,
									data : item
								}
							}));
						}
					});
				},
				autoFocus: true,	      	
				minLength: 0,
				select: function( event, ui ) {	
					$('.job_no').val(ui.item.data.JobNumber);		
				},
				
			});
			// End Reciepent Autocomplete
		});
		
	});	
	function deletePayment() {
		if (confirm("Are you sure you want to delete this payment?")) {
			return true;
		}
		return false;
	}
	function trasfer_fund(){   
		$('#ajax_account_form').modal('show');		
	}
	
	
	/* function paymentAction(targetID,pageaction,objectID,typeVal){
		alert('test');
		$('#ajax_payment_form').modal('show');
		$('#ajaxpageFrom').val(targetID);
	} */
	
    function accountOption(AccountID ){
		if(AccountID == 'All' || AccountID == 'pending' || AccountID == 'cash' ){
			var accountFunction = "";			
			$("#edit_account").attr("onclick", accountFunction);
			$("#edit_account").hide();
			}else {
			var accountFunction = "edit_account_section('"+AccountID+"')";			
			$("#edit_account").attr("onclick", accountFunction);
			$("#edit_account").show();
		}
		
		$.ajax({ 
			url: '<?php echo site_url('payments/index');?>',		
			method: 'post',
			data: {pagetype: "ajax",AccountID:AccountID},
			success: function(html) {			
				$("#ajax_content_payment").empty().append(html);
				$("#top_balance").html($("#bottom_balance").html());	
			}
		});
	}
	
	
	
	
	var PAYMENT_TYPE_CHECK='<?php echo PAYMENT_TYPE_CHECK;?>';
	var PAYMENT_CHARGE_AC='<?php echo PAYMENT_CHARGE_AC;?>';
	var GLOBALACCOUNTID='ALL';
	var GLOBALENTITYID='ALL';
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

<div id="vendorpage"> 
		<div class="container text-center">
		<div class="topOptionButton">
	<div class="col-md-50 col-xs-100 leftCornerBtn" style="">
		
			<div class="text-left page-name-btns" style="position:static;">
			<a id="row_modal_1" href="javascript:void(0);" onclick="paymentAccountType('trasfer_fund_data_form','Transfer Fund');" class="hidden-xs btn blackbtn smallbtn btn-action open-AddDialogTrasferFund">Transfer Funds</a><a id="row_modal_1" href="<?php echo base_url()?>payments/index?AccountID=<?php echo getUndepositFundsAccount()?>" class="btn blackbtn smallbtn btn-action open-AddDialogTrasferFund">Deposit Funds</a><a href="javascript:void(0)" onclick="paymentAccountType('account_data_form','Add Account');" class="btn greenbtn smallbtn btn-action open-AddDialogAccount">Add Account </a> </div>
		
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
		<?php } ?>
	</div>
	</div>

		<div class="table-responsive">
			<div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div>
			<div class="clear"></div>
			<h3 class="subtitle">Select an Account</h3>
		</div>
		<?php
			if(check_privileges('payments')==true){
				if(isset($accountRecords) && $accountRecords!="") { ?>
				<div class="payment_tabs paymentTabsNew">
					<ul class="nav nav-tabs navTabs">
						<li class="active"><a data-toggle="tab" href="#assets">assets</a></li>
						<li><a data-toggle="tab" href="#liabilities">liabilities</a></li>
						<li><a data-toggle="tab" href="#expenses">Expenses</a></li>
					</ul>
					<div class="tab-content tab_design_content">
						<div id="assets" class="tab-pane fade in active">
							<div class="common_table finance_page new_row_finance hidden-xs">
								<div class="col-md-20 col-xs-20">Name</div>
								<div class="col-md-20 col-xs-20">Account</div>
								<div class="col-md-20 col-xs-20">I want to</div>
								<div class="col-md-20 col-xs-20">As of</div>
								<div class="col-md-20 col-xs-20">Balance</div>
								
							</div>
							<?php echo getAccountCategoryList($accountRecords,'Asset');?>
							<div class="finance_table" style="display:none;">
								<div class="finance_reports">
									<div class="report_block"> assets <span>$300.00</span> </div>
									<span>-</span>
									<div class="report_block red"> liabilities <span>$100.00</span> </div>
									<span>=</span>
									<div class="report_block result"> Equity <span>$200.00</span> </div>
								</div>
							</div>
							<div class="finance_table" style="display:none;">
								<div class="finance_reports">
									<div class="report_block"> Income <span>$500.00</span> </div>
									<span>-</span>
									<div class="report_block red"> expenses <span>$200.00</span> </div>
									<span>=</span>
									<div class="report_block result"> revenue <span>$300.00</span> </div>
								</div>
							</div>
						</div>
						<div id="liabilities" class="tab-pane fade">
							<div class="common_table finance_page new_row_finance hidden-xs">
								<div class="col-md-20 col-xs-20">Name</div>
								<div class="col-md-20 col-xs-20">Account</div>
								<div class="col-md-20 col-xs-20">I want to</div>
								<div class="col-md-20 col-xs-20">As of</div>
								<div class="col-md-20 col-xs-20">Balance</div>
								
							</div>
							<?php echo getAccountCategoryList($accountRecords,'Liability');?>
							
							<div class="finance_page chart_row_finance">  
								
								<h3 class="modified_head_finance chartAcHeading"><span>Charge Accounts</span></h3>
								
								<ul class="nav nav-tabs" style="padding-top:30px">
									<li class="active"><a data-toggle="tab" href="#vendors">Vendor</a></li>
									
									<?php
										foreach($CompanyRole as $comRole) {
											
											$value = strtolower(str_replace(" ","_",$comRole['Name']));
											echo '<li><a data-toggle="tab" href="#'.strtolower(str_replace(' ','_',$comRole['Label'])).'">'.$comRole['Label'].'</a></li>';
											
										}
										
									?>
									<li><a data-toggle="tab" href="#clients">Client</a></li>
									<!--<li><a data-toggle="tab" href="#manager">Manager</a></li>
										<li><a data-toggle="tab" href="#sub_contractor">Sub Contractor</a></li>
										<li><a data-toggle="tab" href="#insurance_adjuster">Insurance Adjuster</a></li>
									<li><a data-toggle="tab" href="#owner">Owner</a></li>-->
								</ul>
								
								<div class="tab-content newchartTab">
									<div id="clients" class="tab-pane fade">
										<div class="common_table finance_page new_row_finance hidden-xs">
											<div class="col-md-34 col-xs-20"><a href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=name&sortorder='.$sortOrderName);?>" title="Click to Sort By Name" class="jc_black_link" > Name
											</a>
											</div>
											<div class="col-md-22 col-xs-20"><a class="jc_black_link" href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=emailaddress&sortorder='.$sortOrderEmailAddress);?>" title="Click to Sort By Email Address">Email Address</a>
											</div>
											<div class="col-md-22 col-xs-20">Balance</div>
											<div class="col-md-22 col-xs-20">
												<a class="jc_black_link"  href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=phone&sortorder='.$sortOrderNumber);?>" title="Click to Sort By Number">Phone #
													
													<?php if($sortOrderNumber=='asc' &&  $showCursorNumber=='on') { ?>
														
														<i class="fa fa-sort-asc text-right"></i>
														
														<?php } elseif($sortOrderNumber=='desc' &&  $showCursorNumber=='on') { ?>
														
														<i class="fa fa-caret-up"></i>
														
													<?php } ?>
													
												</a>
											</div>
										</div>
										
										<?php
											$tr = 0;
											if(check_privileges('people')==true){
												if(isset($clientRecords) && $clientRecords!="") { 
													foreach($clientRecords as $record){
														$People_type = $record['company_role'];
														$emailaddress=$record['EmailAddress'];
														if($record["accountbalcnce"]>0){
														?>
														<div class="finance_page new_row_finance_sec" onclick="rowlink('<?php echo site_url('payments/index?entityid='.$record['EntityID'].'&entity=client');?>')" style="cursor:pointer">  
															<div class="col-md-20 col-xs-100" onclick="selectRow('<?php echo $record['PersonID'] ?>')" 
															id="<?php echo $record['PersonID'] ?>"><a href="<?php echo site_url('payments/index?entityid='.$record['EntityID'].'&entity=client');?>"> <?php echo $record['FirstName'].' '.$record['LastName'];?></a>
															</div>
															<div class="col-md-20 col-xs-50" id="<?php echo $record['PersonID'] ?>"><?php echo $emailaddress; ?></div>
															<div class="col-md-20 col-xs-50" >$<?php echo number_format($record["accountbalcnce"],2); ?></div>
															<div class="col-md-20 col-xs-20" id="<?php echo $record['PersonID'] ?>" class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')"><?php  if($record['Number']!=""){
																if($record['AreaCode']!=""){
																	echo '('.$record['AreaCode'].')-';
																}
																echo $record['Number'];
															}?>
															</div>
															<div class="col-md-20 col-xs-20">
																
																<input type="hidden" name="PeopleUserID_<?php echo $record['PersonID']?>" id="PeopleUserID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleUserID']?>" >
																
																<input type="hidden" id="PeopleID_<?php echo $record['PersonID']?>"  name="PeopleID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleID']?>" >
																
															</div>
															
														</div>	
														<?php 
														}
														//$tr++;
													} 
													
												}else { ?>
												<div class="col-md-100 no_data_found" style="text-align:center">
													No Records found in database 
												</div>
												
											<?php } } else { ?>
											<div class="no_data_found col-md-100" style="text-align:center">
												You have not permission to access of people list. 
											</div>
											
										<?php } ?>
										
										
									</div>
									<div id="vendors" class="tab-pane fade in active">
										<table class="table zredstyle table-bordered table-striped nomar mobiletable desktop_table" id="vendorpagetop_charge">
											<thead>
												<tr class="txtalighright">
													<th width="20%" style="min-width:130px;"><a href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=name&sortorder='.$sortOrderName);?>" title="Click to Sort By Name" class="jc_black_link" > Name
													</a></th>
													<th width="10%" style="min-width:120px;">Nick Name </th>
													<th width="10%" style="min-width:130px;"><a class="jc_black_link" href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=emailaddress&sortorder='.$sortOrderEmailAddress);?>" title="Click to Sort By Email Address">Email Address</a></th>
													<th width="10%" style="min-width:120px;">Balance </th>
													<th width="10%" style="min-width:130px;"><a class="jc_black_link"  href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=phone&sortorder='.$sortOrderNumber);?>" title="Click to Sort By Number">Phone #
														
														<?php if($sortOrderNumber=='asc' &&  $showCursorNumber=='on') { ?>
															
															<i class="fa fa-sort-asc text-right"></i>
															
															<?php } elseif($sortOrderNumber=='desc' &&  $showCursorNumber=='on') { ?>
															
															<i class="fa fa-caret-up"></i>
															
														<?php } ?>
														
													</a></th>
													
												</tr>
												
											</thead>
											
											<tbody>
												
												<?php
													if(check_privileges('people')==true){
														if(isset($vendorRecords) && $vendorRecords!="") { 
															foreach($vendorRecords as $record){
																$People_type = $record['company_role'];
																$emailaddress=$record['EmailAddress'];
																if($record["accountbalcnce"]>0){
																?>
																<tr onclick="rowlink('<?php echo site_url('payments/index?entityid='.$record['EntityID'].'&entity=client');?>')" style="cursor:pointer">
																	<td scope="row" onclick="selectRow('<?php echo $record['PersonID'] ?>')" 
																	id="<?php echo $record['PersonID'] ?>"><a href="<?php echo site_url('payments/index?entityid='.$record['EntityID'].'&entity=vendor');?>"> <?php echo $record['Name'];?></a></td>
																	<td class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><a class="nocolor" href="#" data-toggle="tooltip" title="<?php echo $record['NickName'];?>"> <?php echo $record['NickName'];?></a></td>
																	<td scope="row" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><?php echo $emailaddress; ?></td>
																	<td scope="row" >$<?php echo number_format($record["accountbalcnce"],2); ?></td>
																	
																	
																	<td id="<?php echo $record['PersonID'] ?>" class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')"><?php  if($record['Number']!=""){
																		if($record['AreaCode']!=""){
																			echo '('.$record['AreaCode'].')-';
																		}
																		echo $record['Number'];
																	}?></td>
																	
																	
																	<input type="hidden" name="PeopleUserID_<?php echo $record['PersonID']?>" id="PeopleUserID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleUserID']?>" >
																	
																	<input type="hidden" id="PeopleID_<?php echo $record['PersonID']?>"  name="PeopleID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleID']?>" >
																	
																</tr>
																
															<?php }} }else { ?>
															
															<tr class="no_data_found">
																
																<td class="text-success" colspan="10" align="center" style="text-align:center">No Records found in database </td>
																
															</tr>
															
													<?php } } else { ?>
													
													<tr class="no_data_found">
														
														<td class="text-success" colspan="11" align="center" style="text-align:center">You have not permission to access of people list. </td>
														
													</tr>
													
												<?php } ?>
												
											</tbody>
											
										</table>
										
										
									</div>
									<?php ############################# sales person ############### ?>
									<div id="sales_person" class="tab-pane fade">
										
										<table class="table zredstyle table-bordered table-striped nomar mobiletable desktop_table" id="vendorpagetop_charge">
											<thead>
												<tr class="txtalighright">
													<th width="20%" style="min-width:130px;"><a href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=name&sortorder='.$sortOrderName);?>" title="Click to Sort By Name" class="jc_black_link" > Name
													</a></th>
													<th width="10%" style="min-width:130px;"><a class="jc_black_link" href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=emailaddress&sortorder='.$sortOrderEmailAddress);?>" title="Click to Sort By Email Address">Email Address</a></th>
													
													<th width="10%" style="min-width:120px;">Type </th>
													<th width="10%" style="min-width:120px;">Balance </th>
													<th width="10%" style="min-width:130px;"><a class="jc_black_link"  href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=phone&sortorder='.$sortOrderNumber);?>" title="Click to Sort By Number">Phone #
														
														<?php if($sortOrderNumber=='asc' &&  $showCursorNumber=='on') { ?>
															
															<i class="fa fa-sort-asc text-right"></i>
															
															<?php } elseif($sortOrderNumber=='desc' &&  $showCursorNumber=='on') { ?>
															
															<i class="fa fa-caret-up"></i>
															
														<?php } ?>
														
													</a></th>
													
												</tr>
												
											</thead>
											
											<tbody>
												
												<?php
													if(check_privileges('people')==true){
														if(isset($salespersonREC) && $salespersonREC!="") { 
															foreach($salespersonREC as $record){
																$People_type = $record['company_role'];
																$emailaddress=$record['EmailAddress'];
																if($record["accountbalcnce"]>0){
																?>
																<tr onclick="rowlink('<?php echo site_url('payments/index?entityid='.$record['EntityID'].'&entity=client');?>')" style="cursor:pointer">
																	<td scope="row" onclick="selectRow('<?php echo $record['PersonID'] ?>')" 
																	id="<?php echo $record['PersonID'] ?>"><a href="<?php echo site_url('payments/index?entityid='.$record['EntityID'].'&entity=sales');?>"> <?php echo $record['FirstName'].' '.$record['LastName'];?></a></td>
																	<td scope="row" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><?php echo $emailaddress; ?></td>
																	
																	<td class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><a class="nocolor" href="#" data-toggle="tooltip" title="<?php echo $record['AssignedCompanyRole'];?>"> <?php echo $People_type; ?> </a></td>
																	<td scope="row" >$<?php echo number_format($record["accountbalcnce"],2); ?></td>
																	<td id="<?php echo $record['PersonID'] ?>" class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')"><?php  if($record['Number']!=""){
																		if($record['AreaCode']!=""){
																			echo '('.$record['AreaCode'].')-';
																		}
																		echo $record['Number'];
																	}?></td>
																	
																	
																	<input type="hidden" name="PeopleUserID_<?php echo $record['PersonID']?>" id="PeopleUserID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleUserID']?>" >
																	
																	<input type="hidden" id="PeopleID_<?php echo $record['PersonID']?>"  name="PeopleID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleID']?>" >
																	
																</tr>
																
															<?php }} }else { ?>
															
															<tr class="no_data_found">
																
																<td class="text-success" colspan="10" align="center" style="text-align:center">No Records found in database </td>
																
															</tr>
															
													<?php } } else { ?>
													
													<tr class="no_data_found">
														
														<td class="text-success" colspan="11" align="center" style="text-align:center">You have not permission to access of people list. </td>
														
													</tr>
													
												<?php } ?>
												
											</tbody>
											
										</table>
										
									</div>
									
									<div id="manager" class="tab-pane fade">
										<table class="table zredstyle table-bordered table-striped nomar mobiletable desktop_table" id="vendorpagetop_charge">
											<thead>
												<tr class="txtalighright">
													<th width="20%" style="min-width:130px;"><a href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=name&sortorder='.$sortOrderName);?>" title="Click to Sort By Name" class="jc_black_link" > Name
													</a></th>
													<th width="10%" style="min-width:130px;"><a class="jc_black_link" href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=emailaddress&sortorder='.$sortOrderEmailAddress);?>" title="Click to Sort By Email Address">Email Address</a></th>
													
													<th width="10%" style="min-width:120px;">Type </th>
													<th width="10%" style="min-width:120px;">Balance </th>
													<th width="10%" style="min-width:130px;"><a class="jc_black_link"  href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=phone&sortorder='.$sortOrderNumber);?>" title="Click to Sort By Number">Phone #
														
														<?php if($sortOrderNumber=='asc' &&  $showCursorNumber=='on') { ?>
															
															<i class="fa fa-sort-asc text-right"></i>
															
															<?php } elseif($sortOrderNumber=='desc' &&  $showCursorNumber=='on') { ?>
															
															<i class="fa fa-caret-up"></i>
															
														<?php } ?>
														
													</a></th>
													
												</tr>
												
											</thead>
											
											<tbody>
												
												<?php
													if(check_privileges('people')==true){
														if(isset($managerREC) && $managerREC!="") { 
															foreach($managerREC as $record){
																$People_type = $record['company_role'];
																$emailaddress=$record['EmailAddress'];
																if($record["accountbalcnce"]>0){
																?>
																<tr onclick="rowlink('<?php echo site_url('payments/index?entityid='.$record['EntityID'].'&entity=client');?>')" style="cursor:pointer">
																	<td scope="row" onclick="selectRow('<?php echo $record['PersonID'] ?>')" 
																	id="<?php echo $record['PersonID'] ?>"><a href="<?php echo site_url('payments/index?entityid='.$record['EntityID'].'&entity=manager');?>"> <?php echo $record['FirstName'].' '.$record['LastName'];?></a></td>
																	<td scope="row" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><?php echo $emailaddress; ?></td>
																	
																	<td class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><a class="nocolor" href="#" data-toggle="tooltip" title="<?php echo $record['AssignedCompanyRole'];?>"> <?php echo $People_type; ?> </a></td>
																	<td scope="row" >$<?php echo number_format($record["accountbalcnce"],2); ?></td>
																	<td id="<?php echo $record['PersonID'] ?>" class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')"><?php  if($record['Number']!=""){
																		if($record['AreaCode']!=""){
																			echo '('.$record['AreaCode'].')-';
																		}
																		echo $record['Number'];
																	}?></td>
																	
																	
																	<input type="hidden" name="PeopleUserID_<?php echo $record['PersonID']?>" id="PeopleUserID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleUserID']?>" >
																	
																	<input type="hidden" id="PeopleID_<?php echo $record['PersonID']?>"  name="PeopleID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleID']?>" >
																	
																</tr>
																
															<?php } }}else { ?>
															
															<tr class="no_data_found">
																
																<td class="text-success" colspan="10" align="center" style="text-align:center">No Records found in database </td>
																
															</tr>
															
													<?php } } else { ?>
													
													<tr class="no_data_found">
														
														<td class="text-success" colspan="11" align="center" style="text-align:center">You have not permission to access of people list. </td>
														
													</tr>
													
												<?php } ?>
												
											</tbody>
											
										</table>
										
										
									</div>
									
									<div id="sub_contractor" class="tab-pane fade">
										<table class="table zredstyle table-bordered table-striped nomar mobiletable desktop_table" id="vendorpagetop_charge">
											<thead>
												<tr class="txtalighright">
													<th width="20%" style="min-width:130px;"><a href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=name&sortorder='.$sortOrderName);?>" title="Click to Sort By Name" class="jc_black_link" > Name
													</a></th>
													<th width="10%" style="min-width:130px;"><a class="jc_black_link" href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=emailaddress&sortorder='.$sortOrderEmailAddress);?>" title="Click to Sort By Email Address">Email Address</a></th>
													
													<th width="10%" style="min-width:120px;">Type </th>
													<th width="10%" style="min-width:120px;">Balance </th>
													<th width="10%" style="min-width:130px;"><a class="jc_black_link"  href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=phone&sortorder='.$sortOrderNumber);?>" title="Click to Sort By Number">Phone #
														
														<?php if($sortOrderNumber=='asc' &&  $showCursorNumber=='on') { ?>
															
															<i class="fa fa-sort-asc text-right"></i>
															
															<?php } elseif($sortOrderNumber=='desc' &&  $showCursorNumber=='on') { ?>
															
															<i class="fa fa-caret-up"></i>
															
														<?php } ?>
														
													</a></th>
													
												</tr>
												
											</thead>
											
											<tbody>
												
												<?php
													if(check_privileges('people')==true){
														if(isset($subcontractorREC) && $subcontractorREC!="") { 
															foreach($subcontractorREC as $record){
																$People_type = $record['company_role'];
																$emailaddress=$record['EmailAddress'];
																if($record["accountbalcnce"]>0){
																?>
																<tr onclick="rowlink('<?php echo site_url('payments/index?entityid='.$record['EntityID'].'&entity=client');?>')" style="cursor:pointer">
																	<td scope="row" onclick="selectRow('<?php echo $record['PersonID'] ?>')" 
																	id="<?php echo $record['PersonID'] ?>"><a href="<?php echo site_url('payments/index?entityid='.$record['EntityID'].'&entity=subcontract');?>"> <?php echo $record['FirstName'].' '.$record['LastName'];?></a></td>
																	<td scope="row" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><?php echo $emailaddress; ?></td>
																	
																	<td class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><a class="nocolor" href="#" data-toggle="tooltip" title="<?php echo $record['AssignedCompanyRole'];?>"> <?php echo $People_type; ?> </a></td>
																	<td scope="row" >$<?php echo number_format($record["accountbalcnce"],2); ?></td>
																	<td id="<?php echo $record['PersonID'] ?>" class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')"><?php  if($record['Number']!=""){
																		if($record['AreaCode']!=""){
																			echo '('.$record['AreaCode'].')-';
																		}
																		echo $record['Number'];
																	}?></td>
																	
																	
																	<input type="hidden" name="PeopleUserID_<?php echo $record['PersonID']?>" id="PeopleUserID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleUserID']?>" >
																	
																	<input type="hidden" id="PeopleID_<?php echo $record['PersonID']?>"  name="PeopleID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleID']?>" >
																	
																</tr>
																
															<?php } }}else { ?>
															
															<tr class="no_data_found">
																
																<td class="text-success" colspan="10" align="center" style="text-align:center">No Records found in database </td>
																
															</tr>
															
													<?php } } else { ?>
													
													<tr class="no_data_found">
														
														<td class="text-success" colspan="11" align="center" style="text-align:center">You have not permission to access of people list. </td>
														
													</tr>
													
												<?php } ?>
												
											</tbody>
											
										</table>
										
										
									</div>
									
									<div id="insurance_adjuster" class="tab-pane fade">
										<table class="table zredstyle table-bordered table-striped nomar mobiletable desktop_table" id="vendorpagetop_charge">
											<thead>
												<tr class="txtalighright">
													<th width="20%" style="min-width:130px;"><a href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=name&sortorder='.$sortOrderName);?>" title="Click to Sort By Name" class="jc_black_link" > Name
													</a></th>
													<th width="10%" style="min-width:130px;"><a class="jc_black_link" href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=emailaddress&sortorder='.$sortOrderEmailAddress);?>" title="Click to Sort By Email Address">Email Address</a></th>
													
													<th width="10%" style="min-width:120px;">Type </th>
													<th width="10%" style="min-width:120px;">Balance </th>
													<th width="10%" style="min-width:130px;"><a class="jc_black_link"  href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=phone&sortorder='.$sortOrderNumber);?>" title="Click to Sort By Number">Phone #
														
														<?php if($sortOrderNumber=='asc' &&  $showCursorNumber=='on') { ?>
															
															<i class="fa fa-sort-asc text-right"></i>
															
															<?php } elseif($sortOrderNumber=='desc' &&  $showCursorNumber=='on') { ?>
															
															<i class="fa fa-caret-up"></i>
															
														<?php } ?>
														
													</a></th>
													
												</tr>
												
											</thead>
											
											<tbody>
												
												<?php
													if(check_privileges('people')==true){
														if(isset($insuranceadjusterREC) && $insuranceadjusterREC!="") { 
															foreach($insuranceadjusterREC as $record){
																$People_type = $record['company_role'];
																$emailaddress=$record['EmailAddress'];
																if($record["accountbalcnce"]>0){
																?>
																<tr onclick="rowlink('<?php echo site_url('payments/index?entityid='.$record['EntityID'].'&entity=client');?>')" style="cursor:pointer">
																	<td scope="row" onclick="selectRow('<?php echo $record['PersonID'] ?>')" 
																	id="<?php echo $record['PersonID'] ?>"><a href="<?php echo site_url('payments/index?entityid='.$record['EntityID'].'&entity=insurance');?>"> <?php echo $record['FirstName'].' '.$record['LastName'];?></a></td>
																	<td scope="row" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><?php echo $emailaddress; ?></td>
																	
																	<td class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><a class="nocolor" href="#" data-toggle="tooltip" title="<?php echo $record['AssignedCompanyRole'];?>"> <?php echo $People_type; ?> </a></td>
																	<td scope="row" >$<?php echo number_format($record["accountbalcnce"],2); ?></td>
																	<td id="<?php echo $record['PersonID'] ?>" class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')"><?php  if($record['Number']!=""){
																		if($record['AreaCode']!=""){
																			echo '('.$record['AreaCode'].')-';
																		}
																		echo $record['Number'];
																	}?></td>
																	
																	
																	<input type="hidden" name="PeopleUserID_<?php echo $record['PersonID']?>" id="PeopleUserID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleUserID']?>" >
																	
																	<input type="hidden" id="PeopleID_<?php echo $record['PersonID']?>"  name="PeopleID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleID']?>" >
																	
																</tr>
																
															<?php }} }else { ?>
															
															<tr class="no_data_found">
																
																<td class="text-success" colspan="10" align="center" style="text-align:center">No Records found in database </td>
																
															</tr>
															
													<?php } } else { ?>
													
													<tr class="no_data_found">
														
														<td class="text-success" colspan="11" align="center" style="text-align:center">You have not permission to access of people list. </td>
														
													</tr>
													
												<?php } ?>
												
											</tbody>
											
										</table>
										
										
									</div>
									
									<div id="owner" class="tab-pane fade">
										<table class="table zredstyle table-bordered table-striped nomar mobiletable desktop_table" id="vendorpagetop_charge">
											<thead>
												<tr class="txtalighright">
													<th width="20%" style="min-width:130px;"><a href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=name&sortorder='.$sortOrderName);?>" title="Click to Sort By Name" class="jc_black_link" > Name
													</a></th>
													<th width="10%" style="min-width:130px;"><a class="jc_black_link" href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=emailaddress&sortorder='.$sortOrderEmailAddress);?>" title="Click to Sort By Email Address">Email Address</a></th>
													
													<th width="10%" style="min-width:120px;">Type </th>
													<th width="10%" style="min-width:120px;">Balance </th>
													<th width="10%" style="min-width:130px;"><a class="jc_black_link"  href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=phone&sortorder='.$sortOrderNumber);?>" title="Click to Sort By Number">Phone #
														
														<?php if($sortOrderNumber=='asc' &&  $showCursorNumber=='on') { ?>
															
															<i class="fa fa-sort-asc text-right"></i>
															
															<?php } elseif($sortOrderNumber=='desc' &&  $showCursorNumber=='on') { ?>
															
															<i class="fa fa-caret-up"></i>
															
														<?php } ?>
														
													</a></th>
													
												</tr>
												
											</thead>
											
											<tbody>
												
												<?php
													if(check_privileges('people')==true){
														if(isset($ownerREC) && $ownerREC!="") { 
															foreach($ownerREC as $record){
																$People_type = $record['company_role'];
																$emailaddress=$record['EmailAddress'];
																if($record["accountbalcnce"]>0){
																?>
																<tr onclick="rowlink('<?php echo site_url('payments/index?entityid='.$record['EntityID'].'&entity=client');?>')" style="cursor:pointer">
																	<td scope="row" onclick="selectRow('<?php echo $record['PersonID'] ?>')" 
																	id="<?php echo $record['PersonID'] ?>"><a href="<?php echo site_url('payments/index?entityid='.$record['EntityID'].'&entity=owner');?>"> <?php echo $record['FirstName'].' '.$record['LastName'];?></a></td>
																	<td scope="row" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><?php echo $emailaddress; ?></td>
																	
																	<td class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><a class="nocolor" href="#" data-toggle="tooltip" title="<?php echo $record['AssignedCompanyRole'];?>"> <?php echo $People_type; ?> </a></td>
																	<td scope="row" >$<?php echo number_format($record["accountbalcnce"],2); ?></td>
																	<td id="<?php echo $record['PersonID'] ?>" class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')"><?php  if($record['Number']!=""){
																		if($record['AreaCode']!=""){
																			echo '('.$record['AreaCode'].')-';
																		}
																		echo $record['Number'];
																	}?></td>
																	
																	
																	<input type="hidden" name="PeopleUserID_<?php echo $record['PersonID']?>" id="PeopleUserID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleUserID']?>" >
																	
																	<input type="hidden" id="PeopleID_<?php echo $record['PersonID']?>"  name="PeopleID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleID']?>" >
																	
																</tr>
																
															<?php }} }else { ?>
															
															<tr class="no_data_found">
																
																<td class="text-success" colspan="10" align="center" style="text-align:center">No Records found in database </td>
																
															</tr>
															
													<?php } } else { ?>
													
													<tr class="no_data_found">
														
														<td class="text-success" colspan="11" align="center" style="text-align:center">You have not permission to access of people list. </td>
														
													</tr>
													
												<?php } ?>
												
											</tbody>
											
										</table>
										
										
									</div>
									
								</div>
							</div>
							
							
						</div>
						<div id="expenses" class="tab-pane fade">
							<div class="common_table finance_page new_row_finance hidden-xs">
								<div class="col-md-20 col-xs-20">Name</div>
								<div class="col-md-20 col-xs-20">Account</div>
								<div class="col-md-20 col-xs-20">I want to</div>
								<div class="col-md-20 col-xs-20">As of</div>
								<div class="col-md-20 col-xs-20">Balance</div>
								
							</div>
							<?php echo getAccountCategoryExpCogsList($accountRecords);?>
							
						</div>
					</div>
				</div>
				<?php } 	
			} else echo "<li>you have not permission of payment list. please contact to administrator.</li>"; 
		?>
	</div>
</div>
</div>
</div>
</div>
<div class="right_panel"> <span class="right_panel_close_trigger"></span>
	<h1 class="panel_title">Add Payment</h1>
	<?php 
		//include 'ajax_payment_form_slide.php';
		include 'SlideJs.php';
	?>
</div>
<script>
	
	function rowlink(hreflink){
		document.location = hreflink;
		return true;
	}
	
	$(document).ready(function() {
		
		//change_payment_type_balance('1');
		
		$("#nav li a").click(function() {
			
			$("#ajax_content_payment").empty().append("<div id='loading'><img src='<?php echo SITE_THEME;?>default/assets/img/ajax-loader.gif' alt='Loading' /></div>");
			
			$("#nav li a").removeClass('active');
			$("#nav li").removeClass('active');
			$(this).addClass('active');
			$(this).parent().addClass('active');
			$.ajax({ 
				url: this.href,		
				method: 'post',
				data: {pagetype: "ajax"},
				success: function(html) {
					$("#ajax_content_payment").empty().append(html);
				}
			});
			return false;
		});
	});
	
	
	/* function paymentAction(targetID,pageaction,objectID,typeVal){
		alert('test');
		//$('#ajax_payment_form').modal('show');
		showRightSlide();
		//|| objectID=='expense'
		if(objectID=='balance'  ){
		
		getrec_usertype(objectID);
		
		$('#addpayment_balance').show();
		}else{
		$('#payment_data_form').show();
		$('.right_panel.show_right_panel h1.panel_title').text('Add Payment');
		$('#ajaxpageFrom').val(targetID);
		$('#direction').attr('disabled',false);
		$('#addpayment_balance').hide();
		}
		
		
		
	} */
	//account list actions
	$(document).on("change",".accountListActions",function(){
		if($(this).val()!=''){
			switch($(this).val()){
				case 'transfer_funds':
				paymentAccountType(`trasfer_fund_data_form`,`Transfer Fund`);
				break;
				default:
				window.location.href=jobCapperBaseUrl+'payments/index?AccountID='+$(this).val();
				break;
			}
		}
		setTimeout(function(){
			$('.accountListActions').prop('selectedIndex',0);
		},500);
	});
	//cancel button
	$(document).on("click",".slider_content_row button.double_btn.redbtn",function(){
		hideRightSlide();
	});
</script>
<?php //include 'ajax_payment_form.php';?>
<?php /* ?><script src="<?php echo SITE_THEME;?>default/assets/js/payments/ajax_form_slide.js"></script> ?><?php */?>
<?php //include 'account_form.php';?>
<?php //include 'trasfer_fund.php';?>
