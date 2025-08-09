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
				<a id="row_modal_1" href="javascript:void(0);" onclick="paymentAccountType('trasfer_fund_data_form','Transfer Fund');" class="hidden-xs hidden-lg hidden-md hidden-sm btn blackbtn smallbtn btn-action open-AddDialogTrasferFund">Transfer Funds</a><a id="row_modal_1" href="<?php echo base_url()?>payments/index?AccountID=<?php echo getUndepositFundsAccount()?>" class="btn blackbtn smallbtn btn-action open-AddDialogTrasferFund">Deposit Funds</a><a href="javascript:void(0)" onclick="paymentAccountType('account_data_form','Add Account');" class="btn greenbtn smallbtn btn-action open-AddDialogAccount">Add Account </a> </div>
				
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
		
		<!------------------- new mockup layout 17-july-2017----------------->
		
		<div class="balanceSheetOuter">
			<ul class="nav nav-tabs navTabs">
				<li class="active"><a data-toggle="tab" href="javascript:void(0);">Accounts</a></li>
				<li><a data-toggle="tab" href="javascript:void(0);">Charge Accounts</a></li>
				<li><a data-toggle="tab" href="javascript:void(0);">Income</a></li>
				<li><a data-toggle="tab" href="javascript:void(0);">Expenses</a></li>
			</ul>
			<h2 class="balance_sheet_title">
				Balance
				<span>Sheet</span>
			</h2>
			<div class="balanceSheetTable">
				<div class="col-md-50 col-sm-50 col-xs-100">
					<div class="row">
						<div class="balance_sheet_row_th">
							<div class="col-md-60 col-xs-60">Account</div>
							<div class="col-md-40 col-xs-40 balance_label">Balance</div>
						</div>
						<div class="balance_sheet_row_td">
							<h2>Assets</h2>
							<div class="transaction_title">
								<h3>Account Recievable</h3>
							</div>
							<div class="allDetailsOuter_wrrper">
								<span class="accountNumberTransaction col-md-20">*10005.554498</span>
								<div class="transaction_row_td col-md-80">
									<div class="col-md-50 col-xs-60">Accounts Recievable</div>	
									<div class="col-md-50 col-xs-40">
										<span class="amount_digit">$ 0.00</span>
										<a class="fa fa-edit table_ico yellow_ico editAction" title="" href="http://192.168.5.130/jobcapper/edit-job/634"> </a>
									</div>	
								</div>
							</div>
							<div class="transaction_title">
								<h3>Bank</h3>
							</div>
							<div class="allDetailsOuter_wrrper">
								<span class="accountNumberTransaction col-md-20">*10005.554498</span>
								<div class="transaction_row_td col-md-80">
									<div class="col-md-50 col-xs-60">New Roofing Acct</div>	
									<div class="col-md-50 col-xs-40">
										<span class="amount_digit">$ 0.00</span>
										<a class="fa fa-edit table_ico yellow_ico editAction" title="" href="http://192.168.5.130/jobcapper/edit-job/634"> </a>
									</div>	
								</div>
							</div>
							<div class="allDetailsOuter_wrrper">
								<span class="accountNumberTransaction col-md-20">*10005.554498</span>
								<div class="transaction_row_td col-md-80 lastRow">
									<div class="col-md-50 col-xs-60">New Roofing Acct</div>	
									<div class="col-md-50 col-xs-40">
										<span class="amount_digit">$ 0.00</span>
										<a class="fa fa-edit table_ico yellow_ico editAction" title="" href="http://192.168.5.130/jobcapper/edit-job/634"> </a>
									</div>	
								</div>
							</div>
							<div class="totalValueAssets">
								<div class="col-md-60 col-xs-60"><span class="totalAmountValueTitle">Total Assets:</span></div>
								<div class="col-md-40 col-xs-40"><span class="totalAmountValue">$ 0.00</span></div>
							</div>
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
							<div class="transaction_title">
								<h3>Account Payable</h3>
							</div>
							<div class="allDetailsOuter_wrrper">
								<span class="accountNumberTransaction col-md-20">*10005.554498</span>
								<div class="transaction_row_td col-md-80">
									<div class="col-md-50 col-xs-60">Accounts Payable</div>	
									<div class="col-md-50 col-xs-40">
										<span class="amount_digit">$ 0.00</span>
										<a class="fa fa-edit table_ico yellow_ico editAction" title="" href="http://192.168.5.130/jobcapper/edit-job/634"> </a>
									</div>	
								</div>
							</div>
							<div class="transaction_title">
								<h3>Short Term Liabilites</h3>
							</div>
							<div class="allDetailsOuter_wrrper">
								<span class="accountNumberTransaction col-md-20">*10005.554498</span>
								<div class="transaction_row_td col-md-80">
									<div class="col-md-50 col-xs-60">Invoice</div>	
									<div class="col-md-50 col-xs-40">
										<span class="amount_digit">$ 0.00</span>
										<a class="fa fa-edit table_ico yellow_ico editAction" title="" href="http://192.168.5.130/jobcapper/edit-job/634"> </a>
									</div>	
								</div>
							</div>
							<div class="allDetailsOuter_wrrper">
								<span class="accountNumberTransaction col-md-20">*10005.554498</span>
								<div class="transaction_row_td col-md-80">
									<div class="col-md-50 col-xs-60">Office Real Estate</div>	
									<div class="col-md-50 col-xs-40">
										<span class="amount_digit">$ 0.00</span>
										<a class="fa fa-edit table_ico yellow_ico editAction" title="" href="http://192.168.5.130/jobcapper/edit-job/634"> </a>
									</div>	
								</div>
							</div>
							<div class="transaction_title">
								<h3>Long Term Liabilites</h3>
							</div>
							<div class="allDetailsOuter_wrrper">
								<span class="accountNumberTransaction col-md-20">*10005.554498</span>
								<div class="transaction_row_td col-md-80 lastRow">
									<div class="col-md-50 col-xs-60">Note Payable</div>	
									<div class="col-md-50 col-xs-40">
										<span class="amount_digit">$ 0.00</span>
										<a class="fa fa-edit table_ico yellow_ico editAction" title="" href="http://192.168.5.130/jobcapper/edit-job/634"> </a>
									</div>	
								</div>
							</div>
							<div class="totalValueAssets">
								<div class="col-md-60 col-xs-60"><span class="totalAmountValueTitle">Total Liabilites:</span></div>
								<div class="col-md-40 col-xs-40"><span class="totalAmountValue">$ 0.00</span></div>
							</div>
						</div>
						
						<div class="balance_sheet_row_td">
							<h2 class="color_yellow">Equity</h2>
							<div class="transaction_title">
								<h3>Account Payable</h3>
							</div>
							<div class="allDetailsOuter_wrrper">
								<span class="accountNumberTransaction col-md-20">*10005.554498</span>
								<div class="transaction_row_td col-md-80">
									<div class="col-md-50 col-xs-60">Owners Equity</div>	
									<div class="col-md-50 col-xs-40">
										<span class="amount_digit">$ 0.00</span>
										<a class="fa fa-edit table_ico yellow_ico editAction" title="" href="http://192.168.5.130/jobcapper/edit-job/634"> </a>
									</div>	
								</div>
							</div>
							<div class="allDetailsOuter_wrrper">
								<span class="accountNumberTransaction col-md-20">*10005.554498</span>
								<div class="transaction_row_td col-md-80 lastRow">
									<div class="col-md-50 col-xs-60">Owners Equity</div>	
									<div class="col-md-50 col-xs-40">
										<span class="amount_digit">$ 0.00</span>
										<a class="fa fa-edit table_ico yellow_ico editAction" title="" href="http://192.168.5.130/jobcapper/edit-job/634"> </a>
									</div>	
								</div>
							</div>
							
							<div class="totalValueAssets">
								<div class="col-md-60 col-xs-60"><span class="totalAmountValueTitle">Total Equity:</span></div>
								<div class="col-md-40 col-xs-40"><span class="totalAmountValue">$ 0.00</span></div>
							</div>
							<div class="totalValueAssets grandTotalAssets">
								<div class="col-md-60 col-xs-60"><span class="totalAmountValueTitle">Total Liabilites and Equity:</span></div>
								<div class="col-md-40 col-xs-40"><span class="totalAmountValue">$ 0.00</span></div>
							</div>
							
						</div>
						
						
					</div>
				</div>
			</div>
		</div>
		
		<!--------------------- new mockup layout ends----------------->
		
		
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
