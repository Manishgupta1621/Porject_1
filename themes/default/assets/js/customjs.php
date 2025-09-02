<?php $CI =& get_instance();?>
<script type="text/javascript">

	var jobCapperBaseUrl = '<?php echo base_url() ?>';
	var perPage = '';
	var Ispayout = '';
	var APPENDPAYMENTELEMENT = '';
	var dataTablePaginateLimit = 50;

	var LOGGEDUSERID = '';

	//get lastPart of url
	$.lastPartUrl = function (currentUrl) {
		return currentUrl.substr(currentUrl.lastIndexOf('/') + 1);
	}
	var JOBID = $.lastPartUrl('<?php echo current_url() ?>');

	/****************************************************************************************************************************
	* Navigation page script starts.
	*****************************************************************************************************************************/



	/*
	*********************************************************************************************************************
	* This code is used for "Add Money" Slider in finance page. 
	*********************************************************************************************************************
	*/

	var IsSubscriptionOver = '<?php echo $IsSubscriptionOver ?? "No" ?>';
	var buffinvoiceId = 0;
	var buffInvoiceBalence = 0;
	var buffInvoicePaymentReload = 0;
	//add client payment method	
	function addClientPayment(urls, title, appendId, invoiceId = 0, invoiceBalence = 0) {
		if (invoiceId) {
			buffinvoiceId = invoiceId;
		} else {
			buffinvoiceId = 0;
		}

		if (invoiceBalence) {
			buffInvoiceBalence = invoiceBalence;
		} else {
			buffInvoiceBalence = 0;
		}

		if (invoiceBalence) {
			buffInvoiceBalence = invoiceBalence;
		} else {
			buffInvoiceBalence = 0;
		}


		save_payment = 1;

		if (IsSubscriptionOver == 'yes') {
			$('#subscriptionOverMessage').modal('show');
			return false;
		}
		var paymentsubmittype = '';
		if (appendId == 'paybalance') {
			paymentsubmittype = 'paybalance';
			appendId = 'miscellaneousPayment';
		}

		<?php
		if (isset($_GET["AccountID"]) && $_GET["AccountID"] != '') {
			?>
			urls = urls + '&AccountID=<?php echo $_GET["AccountID"]; ?>';
			<?php
		}
		?>

		if (paymentsubmittype != '') {

			urls = urls + '&paymentsubmittype=' + paymentsubmittype + '&entityid=<?php echo $_GET["entityid"]; ?>&entity=<?php echo $_GET["entity"]; ?>';
		}

		showRightSlide();
		$('.show_right_panel h1.panel_title').text(title);

		APPENDPAYMENTELEMENT = appendId;

		$.ajax({
			url: urls,
			type: "get",
			async: false,
			success: function (data) {
				if (data == '') {
					//window.location.href="<?php echo base_url() ?>login";
					//return false;
				}


				$('#loading-jobcapper-slide').fadeOut(1000);
				var result = $.parseHTML(data);
				var html = $(result).find('#add_venderpage').html();
				$('.show_right_panel div.container').remove();
				if ($('.empty_row_payment').length > 0) {
					$('.empty_row_payment').remove();
				}
				$('.panel_title').after(html);
				$(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").focus(function () {
					$(this).closest('.slider_content_row').addClass("focused");
				});
				$(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").blur(function () {
					$(this).closest('.slider_content_row').removeClass("focused");
				});


				$(".accordion").accordion({
					collapsible: true,
					autoHeight: false,
					animated: 'swing',
					changestart: function (event, ui) {
						child.accordion("activate", false);
					},
					activate: function (event, ui) {
						var scrollTop = $(".accordion").scrollTop();
						if (!ui.newHeader.length) return;
						var top = $(ui.newHeader).offset().top;
						$("html,body").animate({
							scrollTop: scrollTop + top - 35
						}, "fast");

					}
				});

				$('.mobile_only_table .table_head_parent .table_row .table_head').each(function () {
					var currentThIndex = $(this).index();
					var currentThText = $(this).text();
					var elemnt = parseInt(currentThIndex) + 1;
					$(".mobile_only_table .table_data_parent .table_row .table_data:nth-child(" + elemnt + ")").append("<span class='responsive_headings'>" + currentThText + "</span>");
				});

				if (appendId == 'jobViewClientPayment') {
					if ($("#payment_type").val() == '<?php echo PAYMENT_TYPE_CHECK; ?>') {
						$("#Account_auto_id").val(<?php echo $UndepositedID; ?>);
					}
				}

				//$(".datepicker_field").click(function(){ $('.datepicker_field_input').datepicker().datepicker( "show" );});
				//$(".cc").click(function(){ $('.cc').datepicker().datepicker( "show" );});
				//$(".datepicker_field:last").click(function(){ $('.datepicker_field_input:last').datepicker().datepicker( "show" );});

				$("#payment_date_add").datepicker({
					changeYear: true,
				});
				$("#payment_date_add").datepicker("option", "dateFormat", "m/d/y");
				$("#payment_date_edit").datepicker({
					changeYear: true,
				});
				$("#payment_date_edit").datepicker("option", "dateFormat", "m/d/y");
				$("#payment_date_add").datepicker('setDate', new Date());

				getEmpType($.urlParam('param', urls));//get vendor,subbcontractor and manager dropdown

				recitype = selectPayCategory(appendId);

				/*Code commented by Shakti 3-1-2018
				* it was not displaying the options in the Add Income slider on Finance page
				*/

				//$("#recipient").find("option.misc_data").hide();

				$("#recipient").find("option." + recitype + "data").show();


				$("#splitcheck").click(function () {

					if ($(this).is(':checked')) {
						$("#splitcheckoption").show();
					} else {
						$("#splitcheckoption").hide();
					}

				});

				var mainjobid = $("#main_job_id").val();

				$("#jobamount").html(sumjq('.jobamount' + mainjobid));
				$("#totalamount").html(sumjq('.totalamount'));


				$('#jobCapperJoballchecknum').click(function () {
					$("#myModal_allchecknum_Option").modal('show');

				});

				$('.tbl-accordion-nested').each(function () {

					var thead = $(this).find('thead');
					var tbody = $(this).find('tbody');

					tbody.hide();
					thead.click(function () {
						tbody.slideToggle();
					})
				});

				//datepicker
				// $('.datepicker_field_input').datepicker({
				// changeYear: true,

				// });
				//datepicker_field

				$('.viewJobTopHeader').find('.heading-type-main').remove();
				$('.mrgnnHeadtitle').remove();
				$('form#addpayment a#row_modal_1').attr('data-target', 'myModal_1_sales');
				$('form#addpayment a#jobCapperJoballchecknum').attr('data-target', 'myModal_allchecknum_Option');
				$('#Account_auto_id').parents('.slider_content_row').prev().show();
				$('#Account_auto_id').parents('.slider_content_row').prev().prev().show();


				$("input[name='expense_account_id']").val('Contract Labor');
				$('#Account_id').val('<?php echo PAYMENT_CATEGORY_DEFAULT_SUBCONTROCTOR_PAYMENT_ID; ?>');
				if ($(".perMask").length) {
					$(".perMask").maskMoney({ thousands: '', decimal: '.', allowZero: true, suffix: ' %' });
				}
				if ($(".curMask").length) {
					$(".curMask").maskMoney({ thousands: ',', decimal: '.', allowZero: true, prefix: ' $' });
				}
				if ($(".phone_number").length) {
					$(".phone_number").mask("(999)-999-9999");
				}

				$("#statustxt").val('');

				//alert('testtest');
				console.log('change_payment_type 390');
				//payment type section

				change_payment_type('1', 'add');


				//$('#amount').focus(); 
				$('#recipient').focus();
				$('#sales_person').autocomplete({
					source: function (request, response) {
						$.ajax({
							url: '<?php echo site_url('jobpayment/sales_person_autocomplete'); ?>',
							dataType: "json",
							method: 'post',
							data: {
								sales_person_name: request.term,
							},
							success: function (data) {
								response($.map(data, function (item) {
									return {
										label: item.PersonName,
										value: item.PersonName,
										data: item
									}
								}));
							}
						});
					},
					autoFocus: true,
					minLength: 0,
					select: function (event, ui) {
						$('#recipient').val(ui.item.data.PersonID);
					}
				});
			}
		});
	}

	function setBuffInvoicePaymentReload() {
		buffInvoicePaymentReload = 1;
	}

	function showRightSlide() {
		LOGGEDUSERID = '<?php echo $CI->session->userdata('user_id') ?>';
		if (LOGGEDUSERID == '' || LOGGEDUSERID == null) {
			window.location.href = "<?php echo base_url() ?>login";
			return false;
		}
		$(".right_panel").addClass("show_right_panel");
		$("body").addClass("push");
	}


	//get vendor html content
	function getEmpType(empid, payment_id) {
		$.ajax({
			type: "POST",
			url: "<?php echo base_url() ?>jobpayment/getRecipient/" + empid + "/" + payment_id,
			data: { job_base_id: '<?php echo $JobBaseID ?>' },
			success: function (resp) {
				$('#People_div').html(resp);
				$('#People_div_2').html(resp);
				$('#People_div_3').html(resp);
			}
		});
	}

	/*
	*****************************************************
	* This code is used in /jobcapper/payments/accounts *
	*****************************************************
	*/
	var MAINPAGENAME = 'finance';

	var save_payment = 1;

	$(document).ready(function () {
		$("#accountDate_add").datepicker({
			changeYear: true,
		});
		$("#accountDate_add").datepicker("option", "dateFormat", "mm/dd/y");
	});

	function updateDefaultCategory(trec) {

		/*   SubContractor Comm(COGS) - default for Job View Subcontractors
	   Sales Rep Comm(COGS) - default for job view Sales Reps
	   Manager Comm(COGS) - default for job view Managers
	   Materials(COGS) - default for job view Vendors
	   Miscellaneous(COGS) - default for job view Miscellaneous module slider(Select Payee)
   
	   SubContractor Comm - default for Finance(non job) Subcontractors
	   Sales Rep Comm - default for Finance(non job) Sales Reps
	   Manager Comm - default for Finance(non job) Managers
	   Materials & Supplies - default for Finance(non job) Vendors
	   Miscellaneous - default for Finance(non job) slider(Select Payee) */
		if (MAINPAGENAME == 'finance') {


			var opt_text = $(trec).find(':selected').data("tbl");
			console.dir(opt_text);
			//$(".paymentcategory_dropdown").prop('selectedIndex', 0);
			//$('#select option:contains(ABC)').selected;
			if (opt_text == 'Client') {
				var selectedText = "Contract Labor(COGS)";
			} else if (opt_text == 'Person') {
				var selectedText = "SubContractor Comm";
			} else if (opt_text == 'Vendor') {
				var selectedText = "Materials and Supplies";
			} else if (opt_text == 'Misc') {
				var selectedText = "Miscellaneous Expenses";
			} else if (opt_text == 'Sales_Rep') {
				var selectedText = "Sales Rep Comm";
			} else if (opt_text == 'Manager') {
				var selectedText = "Manager Comm";
			} else {
				var selectedText = "";
			}


			if (selectedText != '') {
				$('.paymentcategory_dropdown option').map(function () {
					if ($(this).text() == selectedText) return this;
				}).attr('selected', 'selected');
			}

		}
	}

	function calulateamount(mainjobid) {

		//console.log('sdasdd');
		var mainjobid = $("#main_job_id").val();

		//alert($("#jobamount").length);
		//console.log(sumjq('.jobamount'+mainjobid));
		//console.log($("#jobamount").length);

		$("#jobamount").html(sumjq('.jobamount' + mainjobid));
		$("#totalamount").html(sumjq('.totalamount'));

	}

	//change payment type method
	function change_payment_type(payment_type_value, fnctype) {

		$("#PrintExpensesJobsEdit").hide();
		$("#payment_check_option").hide();
		$("#splitcheck").hide();
		$("#splitcheck").attr("disabled", "true");
		$("#splitcheck_div").hide();
		$('#check').attr('data-parsley-required', 'false');

		if (payment_type_value == '<?php echo PAYMENT_TYPE_CHECK; ?>') {
			$("#PrintExpensesJobsEdit").show();
			$('#check').attr('data-parsley-required', 'true');
			$("#payment_check_option").show();
			$("#splitcheck").show();
			$("#splitcheck").removeAttr("disabled");
			$("#splitcheck_div").show();
			$("#PrintExpensesJobs").show();
		}
		if (payment_type_value == '<?php echo PAYMENT_TYPE_CREDIT_CARD; ?>') {
			$("input[name='expense_account_id']").val('Accounts Payable');
			$('#Account_id').val('<?php echo PAYMENT_CATEGORY_ACCOUNT_PAYABLE_ID; ?>');
		} else {
			$("input[name='expense_account_id']").val('');
			$('#Account_id').val('');
		}

		$("#Account_auto_id").show();
		$(".fromaccount_rec").show();
		if (payment_type_value == '<?php echo PAYMENT_CHARGE_AC; ?>') {
			$("#Account_auto_id").hide();
			$(".fromaccount_rec").hide();
		}


		// $("#Account_auto_id option").show();
		//alert(jobViewClientPayment);
		if (APPENDPAYMENTELEMENT == 'jobViewClientPayment') {
			AccountPaymentTypeSelectionClient(payment_type_value, fnctype);
		} else {
			AccountPaymentTypeSelectionExpense(payment_type_value, fnctype);
		}

	}

	// change_payment_account for changing accounts
	function change_payment_account(th) {
		var selected = $(th).find('option:selected');
		var category = selected.data('category');
		((category == 'Bank') ? $("#makeDepositClientPayment").fadeIn() : $("#makeDepositClientPayment").fadeOut());
	}

	function curformat(total) {
		var neg = false;
		if (total < 0) {
			neg = true;
			total = Math.abs(total);
		}
		return (neg ? "-$" : '$') + parseFloat(total, 10).toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, "$1,").toString();

	}

	sumjq = function (selector) {
		var sum = 0;

		$(selector).each(function () {
			/*  
				@Developer: Ahan
				@Method: from customjs.php
				@Params: 
				@Creation Date: 10/29/2018
				@Description: Fixed $NAN issue.
			*/
			sum += Number($(this).val().replace('$', '').replace(/\,/g, ''));
		});
		return curformat(sum);
	}



	/*account selection*/
	var selectedIndex = 0;
	var allselectedopt = '';
	var allselectedopt1 = 1;
	function AccountPaymentTypeSelectionClient(payment_type_value, fnctype) {

		if (allselectedopt1 == 1) {
			allselectedopt1 = 0;
			allselectedopt = $('#Account_auto_id').html();
		}
		$("#Account_auto_id").html(allselectedopt);

		$("#Account_auto_id option").each(function () {
			var currentText = $(this).text().toLowerCase();
			switch (payment_type_value) {
				case '1':
				case '2':
					if (($(this).data('type') == 'Asset') && ($(this).data('category') == 'Bank')) {
						$(this).show();
						if (selectedIndex == 0) {
							selectedIndex = $(this).val();
						}
					} else
						if (currentText.indexOf('cash') >= 0) {
							$(this).show();
							if ($(this).data('category') == 'Undeposited Funds') {
								selectedIndex = $(this).val();
							}
						} else

							if (currentText.indexOf('undeposited funds') >= 0) {
								$(this).show();
								if ($(this).data('category') == 'Undeposited Funds') {
									selectedIndex = $(this).val();
								}
							} else {
								$(this).remove();
							}

					break;
				case '3':
				case '6':
				case '4':

					if (($(this).data('type') == 'Asset') && ($(this).data('category') == 'Bank')) {
						$(this).show();
						if (selectedIndex == 0) {
							selectedIndex = $(this).val();
						}
					} else {
						$(this).remove();
					}
					break;
				case '5':
					if (($(this).data('type') == 'Asset') && ($(this).data('category') == 'Bank')) {
						$(this).show();
						if (selectedIndex == 0) {
							selectedIndex = $(this).val();
						}
					} else
						/* edited on 3-02-2018 */
						if (currentText.indexOf('cash') >= 0 || currentText.indexOf('undeposited funds') >= 0) {
							$(this).show();
							if ($(this).data('category') == 'Undeposited Funds') {
								selectedIndex = $(this).val();
							}
						} else {
							$(this).remove();
						}
					break;
			}
		});

		if (fnctype == 'add' || typeof fnctype === "undefined") {
			$("#Account_auto_id").val(selectedIndex);
		}


		selectedIndex = 0;
	}

	/* code used in add money slider. */

	//add payment

	/* code used in add money slider. */
	var saveagain = 0;
	/* edited on 2-08-2018*/
	$(document).on("click", "form#addpayment button.double_btn.greenbtn", function (e) {
		e.preventDefault();
		saveagain = 1;
		/* edited on 2-08-2018*/
		var isReloadable = <?php echo $CI->uri->segment(2) == 'accounts' ? 0 : 1; ?>;

		if (buffInvoicePaymentReload) {
			submitaddpaymentform(buffInvoicePaymentReload);
		} else {
			submitaddpaymentform(isReloadable);
		}
	});

	
	function submitaddpaymentform(isReloadable = false) {

		var slideTitle = $('.panel_title').text();
		var paymentSubmitType = '';
		if (APPENDPAYMENTELEMENT == 'jobViewClientPayment') {
			paymentSubmitType = 'Client';
		} else {
			paymentSubmitType = 'Expense';
		}

		if ($("#save_payment_type").val() == 'edit') {
			var url = $('#addpayment').attr('action').replace('add', 'edit/' + $("#payment_id").val());
		} else {
			var url = $('#addpayment').attr('action');
		}

		if ($('#addpayment').parsley().validate()) {

			if (save_payment == 0) {
				return false;
			}
			save_payment = 0;

			var data = $('#addpayment').serialize() + "&paymentSubmitType=" + paymentSubmitType;

			if (buffinvoiceId) {
				data = data + "&invoiceId=" + buffinvoiceId;
			}

			if (buffInvoiceBalence) {
				data = data + "&invoiceBalance=" + buffInvoiceBalence;
			}

			$.ajax({
				url: url,
				type: "post",
				dataType: "json",
				data: data,
				success: function (data, textStatus, xhr) {
					/* if(data!=''){
					alert(data);
					}else */
					if (xhr.status == 200) {

						//console.log(data.payment_id);


						//getAccountPayments(data.payment_id);

						//window.location.reload();

						// getLastClientPayment(slideTitle);

						if (saveagain == 1) {
							hideRightSlide();
						}
						/* updated on 1-31-2018 */
						/* edited on 2-08-2018*/
						if (isReloadable) {
							window.location.reload();
						}
					}
				}
			});
		}

	}

	//common hideRightSlide
	function hideRightSlide(){
		$('.show_right_panel div.container').remove();
		$(".right_panel").removeClass("show_right_panel");
		$("body").removeClass("push");
		hideSlideAll();
		$('#loading-jobcapper-slide').show();
	}
	
	//common hideSlideAll
	function hideSlideAll(){
		$('#noteSectionSlideAdd,#noteSectionSlideEdit,#crewSectionAdd').hide();
		$('.docSectionSlideAdd').hide();
		$('#assignedSalesPersonJob').hide();
	}

	//===========Addeed New From paymentSlideJs.php file===========================//

  	//delete document icon
	function delete_job_document(document_id){

		if (confirm("Are you sure you want to delete this document?")) {
			var document_id =   document_id;
			$.ajax({
				type: "POST",
				url:  "<?php echo site_url('jobs/deletedocument');?>",
				data: {document_id : document_id},
				dataType: "json",					
				success: function(resp){
				var count = $('#DocumentTable tbody').children().length;
				if(count == 1){
					$('#DocumentTable').append('<tr id="Document_TR_No_Documents"><td colspan="3"> No Documents Found</td></tr>');
				}
				$("#Document_TR_"+document_id).remove();
				}
			});
		}
		return false;
	}

	
	//getPaymentNote	
	function getPaymentNote(id){
		$('#notesContentDiv').empty();
		$('#notesContentModal').modal('hide');
		$.ajax({
			type:'get',
			url:'<?php echo base_url()?>jobs/getPaymentNote/'+id,
			datatype:'text/html',
			success:function(response){
				$('#notesContentDiv').html(response);
				$('#notesContentModal').modal('show');
			}
		});
	}

	function edit_account_section(account_id) {
		$("#myModalLabel1").html("Edit Account");
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('payments/account_info'); ?>",
			data: { account_id: account_id },
			dataType: "json",
			success: function (accountData) {

				$('form#account_data_form_edit input#account_balance').val(accountData.account_balance);
				$('form#account_data_form_edit input#account_name').val(accountData.account_name);
				$('form#account_data_form_edit input#urlaccountid').val(accountData.account_number);
				$('form#account_data_form_edit input#accountID').val(accountData.accountID);
				$('form#account_data_form_edit input#accountPaymentID').val(accountData.accountPaymentID);
				$('form#account_data_form_edit input#account_create_date').val(accountData.Date);
				if (accountData.accountIsPermanent == false) { $("#QuickAccountDelete").show(); }
				$("#myModalLabel1").html("Edit Account");
				$("#accountactionType").val("edit");

			},
			complete: function (res) {
				$('#ajax_account_form').modal('show');
			}
		});
	}

	/****************************************************************************************************************************
	* /payments/index page script starts.
	*****************************************************************************************************************************/
	var showSearchBottom = '<?php echo $showSearchFormBottom; ?>';
	var selectedid = '<?php echo $_GET["recid"]; ?>';
	var GLOBALACCOUNTID = '<?php echo $_GET["AccountID"] ?>';
	var GLOBALENTITYID = '<?php echo $_GET["entityid"] ?>';
	var showSearch = '<?php echo $showSearch; ?>';

	$(document).ready(function () {
		var showSearch = '<?php echo $showSearchForm; ?>';
		if (showSearch == 1) {
			$("#SearchFormArea").show();
			$(".advance-search").hide();
		} else {
			$("#SearchFormArea").hide();
		}

		// $( "#SearchFormShow, .shprc" ).click(function() {

		// $( "#SearchFormArea" ).slideToggle( "slow" );	
		// $( ".advance-search" ).slideToggle("slow" );			
		// });

		// $( "#SearchFormHide, .shprc,.SearchCancel" ).click(function() {
		// $( "#SearchFormArea" ).slideToggle( "slow" );			
		// if(showSearch==0){
		// $( ".advance-search" ).slideToggle("slow" );
		// }else{
		// $( ".advance-search" ).slideDown();
		// }		
		// });
	});

	//edit payment method recipient
	function editClientPayment(urls, title, appendId, hiddenpaymentId, th) {
		save_payment = 1;
		if (IsSubscriptionOver == 'yes') {
			$('#subscriptionOverMessage').modal('show');
			return false;
		}


		$('#myModal_allchecknum_Option').modal('hide');

		showRightSlide();
		$('.show_right_panel h1.panel_title').text("Edit " + title + " Payment");


		APPENDPAYMENTELEMENT = appendId;
		HIDDENPAYMENTID = hiddenpaymentId;
		GLOBALTHIS = $(th);


		$.ajax({
			url: urls,
			type: "get",
			success: function (data) {

				if (data == '') {
					window.location.href = "<?php echo base_url() ?>login";
					return false;
				}

				var result = $.parseHTML(data);
				var html = $(result).find('#add_venderpage').html();
				$('.show_right_panel div.container').remove();
				if ($('.empty_row_payment').length > 0) {
					$('.empty_row_payment').remove();
				}

				$('.panel_title').after(html);
				if (APPENDPAYMENTELEMENT != 'salespayment') {
					//alert($.urlParam('entityid',urls));
					//alert($.urlParam('param',urls));
					results = new RegExp('[\?&]param=([^&#]*)').exec(urls);

					$paramsid = results[1] || 0;
					getEmpType($paramsid, HIDDENPAYMENTID);//get vendor,subbcontractor and manager dropdown
				}
				$('#jobCapperJoballchecknum').click(function () {
					$("#myModal_allchecknum_Option").modal('show');
				});

				/* $( "#accordion" ).accordion({
				  heightStyle: "fill"
				}); */

				$('.tbl-accordion-nested').each(function () {

					var thead = $(this).find('thead');
					var tbody = $(this).find('tbody');

					tbody.hide();
					thead.click(function () {
						tbody.slideToggle();
					})
				});


				var receiptType = $.urlParam('param', urls);
				//$('input[name="recipient_type"]').val(receiptType);
				//datepicker
				$("#payment_date_add").datepicker({
					changeYear: true,
				});
				$("#payment_date_add").datepicker("option", "dateFormat", "m/d/y");
				$("#payment_date_edit").datepicker({
					changeYear: true,
				});
				$("#payment_date_edit").datepicker("option", "dateFormat", "m/d/y");
				if ($("#payment_date_edit").val() == '') {
					$("#payment_date_add").datepicker('setDate', new Date());
				}
				//$('#amount').focus(); 
				$('#recipient').focus();

				$(".datepicker_field").click(function () { $('.datepicker_field_input').datepicker().datepicker("show"); });



				if ($("#splitcheck").is(':checked')) {
					$("#splitcheckoption").show();
					$("#splitcheckoption1").show();
				}


				$("#splitcheck").click(function () {

					if ($(this).is(':checked')) {
						$("#splitcheckoption").show();
						$("#splitcheckoption1").show();
					} else {
						$("#splitcheckoption").hide();
						$("#splitcheckoption1").hide();
					}

				});

				var mainjobid = $("#main_job_id").val();

				$("#jobamount").html(sumjq('.jobamount' + mainjobid));
				$("#totalamount").html(sumjq('.totalamount'));

				//set dropdown selected
				setTimeout(function () {
					if ($("#checknum_" + appendId + "_" + hiddenpaymentId).val() == '1') {
						$('#payment_type').val(1);
					}
					if (APPENDPAYMENTELEMENT != 'jobViewClientPayment') {
						$("input[name='expense_account_id']").val($("#account_" + appendId + "_" + hiddenpaymentId).val());
					}
					if (APPENDPAYMENTELEMENT == 'salespayment') {
						$("#sales_person").val($("#paidto_" + appendId + "_" + hiddenpaymentId).val());
					} else if (APPENDPAYMENTELEMENT == 'miscellaneousPayment') {

						//$("#recipient").val($("#paidto_"+appendId+"_"+hiddenpaymentId).val());
						///alert($("#paidto_"+appendId+"_"+hiddenpaymentId).val());
					} else {
						$("#recipient option:contains(" + $.ucfirst($("#paidto_" + appendId + "_" + hiddenpaymentId).val() + ")")).attr('selected', 'selected');
					}
					if (APPENDPAYMENTELEMENT == 'jobViewClientPayment') {
						$('#Account_auto_id').parents('.slider_content_row').prev().show();
						$('#Account_auto_id').parents('.slider_content_row').prev().prev().show();
						if ($("#checknum_" + appendId + "_" + hiddenpaymentId).val() != 1) {
							$('form#editpayment div#payment_check_option').hide();
							$('form#editpayment div#payment_check_option').removeAttr('data-parsley-required');
							$('form#editpayment input#check').attr('data-parsley-required', 'false');
						}
					} else {
						//$('#Account_auto_id').parents('.slider_content_row').prev().show();
						//$('#Account_auto_id').parents('.slider_content_row').prev().prev().show();
						change_payment_type($("#checknum_" + appendId + "_" + hiddenpaymentId).val(), 'edit');
					}
					change_payment_type($('form#addpayment select#payment_type').val(), 'edit');
					// $('form#editpayment select#payment_type').val($("#checknum_"+appendId+"_"+hiddenpaymentId).val());
					//$("#Account_auto_id").val($("#account_type_"+appendId+"_"+hiddenpaymentId).val());

				}, 500);
				setTimeout(function () {
					if (APPENDPAYMENTELEMENT == 'salespayment') {
						$("#sales_person").val($("#paidto_" + appendId + "_" + hiddenpaymentId).val());
					} else if (APPENDPAYMENTELEMENT == 'miscellaneousPayment') {
						//$("#recipient").val($("#paidto_"+appendId+"_"+hiddenpaymentId).val());
					} else {
						$("#recipient option:contains(" + $.ucfirst($("#paidto_" + appendId + "_" + hiddenpaymentId).val() + ")")).attr('selected', 'selected');
					}
				}, 500);
				$('.viewJobTopHeader').find('.heading-type-main').remove();
				$('.mrgnnHeadtitle').remove();
				if ($(".perMask").length) {
					$(".perMask").maskMoney({ thousands: '', decimal: '.', allowZero: true, suffix: ' %' });
				}
				if ($(".curMask").length) {
					$(".curMask").maskMoney({ thousands: ',', decimal: '.', allowZero: true, prefix: ' $' });
				}
				if ($(".phone_number").length) {
					$(".phone_number").mask("(999)-999-9999");
				}
				setTimeout(function () {
					var divWidth = $('input.form-control.expense_account.ui-autocomplete-input').width();
					$('.ui-autocomplete').css('min-width', (parseFloat(divWidth) + 24) + 'px');
				}, 500);
				$(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").focus(function () {
					$(this).closest('.slider_content_row').addClass("focused");
				});
				$(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").blur(function () {
					$(this).closest('.slider_content_row').removeClass("focused");
				});
				$(".accordion").accordion({
					collapsible: true,
					autoHeight: false,
					animated: 'swing',
					changestart: function (event, ui) {
						child.accordion("activate", false);
					},
					activate: function (event, ui) {
						var scrollTop = $(".accordion").scrollTop();
						if (!ui.newHeader.length) return;
						var top = $(ui.newHeader).offset().top;
						$("html,body").animate({
							scrollTop: scrollTop + top - 35
						}, "fast");
					}
				});
				$('.mobile_only_table .table_head_parent .table_row .table_head').each(function () {
					var currentThIndex = $(this).index();
					var currentThText = $(this).text();
					var elemnt = parseInt(currentThIndex) + 1;
					$(".mobile_only_table .table_data_parent .table_row .table_data:nth-child(" + elemnt + ")").append("<span class='responsive_headings'>" + currentThText + "</span>");
				});

				$('#sales_person').autocomplete({
					source: function (request, response) {
						$.ajax({
							url: '<?php echo site_url('jobpayment/sales_person_autocomplete'); ?>',
							dataType: "json",
							method: 'post',
							data: {
								sales_person_name: request.term,
							},
							success: function (data) {
								response($.map(data, function (item) {
									return {
										label: item.PersonName,
										value: item.PersonName,
										data: item
									}
								}));
							}
						});
					},
					autoFocus: true,
					minLength: 0,
					select: function (event, ui) {
						$('#recipient').val(ui.item.data.PersonID);
					}
				});
				setTimeout(function () {
					$('#loading-jobcapper-slide').fadeOut(1000);
				}, 800);
			}

		});
	}

	$(document).on("click", "#QuickAccountAddSave", function () {

		$.ajax({
			type: "post",
			url: "<?php echo site_url('payments/editAccountSave'); ?>",
			data: $('#account_data_form_edit').serialize(),
			datatype: "text/html",
			success: function (accountData) {
				//alert();
				$('#ajax_account_form').modal('hide');
				location.reload();
			}
		});
	});

	//used for make deposit button on Add Money slider.
	function getPaymentsAjax(id, type) {
		$.ajax({
			type: "POST",
			url: "<?php echo base_url() ?>jobs/getPayments/" + id + "/" + type,
			datatype: 'text/html',
			success: function (payments) {
				if (payments != '') {
					var html = $.parseHTML(payments);
					var totalAmount = $(html).find('.jobViewPaymentTotalAmount').val();
					$('#' + type + 'PaymentBody').html(payments);
					$('#' + type + 'PaymentBody').parents('table').prev('.modified_head').find('.view-job-payment-list-span').text(totalAmount);
				}
			}
		});
	}

	//viewLeftJob
	function viewLeftJob() {
		var href = "<?php echo current_url() ?>";
		var jobId = href.substr(href.lastIndexOf('/') + 1);
		$.ajax({
			url: '<?php echo base_url() ?>jobs/viewjob_left/' + jobId,
			success: function (data) {
				if (data != '') {
					$("#dynamicJobViewLeft").html(data);
				}
			}
		});
	}


	//delete payment common slide used on /jobpayment/add/88?param=1 for delete button

	function deleteSlidePayment(th, url, amt, type, totalAmt, id) {

		$('#delContentDiv').empty();
		$('#delContentModal').modal('hide');

		if (IsSubscriptionOver == 'yes') {
			$('#subscriptionOverMessage').modal('show');
			return false;
		}

		var message = "Are you sure you want to delete this payment?";

		if (type != '') {

			var message = "Deleting $" + amt + " payment will result in the removal of related payments included in $" + totalAmt + " " + type + ".";
			if (type == 'split_check') {
				var message = "Deleting $" + amt + " payment will result in the removal of related payments included in $" + totalAmt + " split check.";
			}

			$.ajax({
				type: 'get',
				url: '<?php echo base_url() ?>jobs/split_dep_payment/' + id + '/' + type,
				datatype: 'text/html',
				success: function (response) {

					$('#alert_msg').html(message);
					$('#delContentDiv').html(response);
					//$('#delContentModal').modal('show');
					$('#delContentModal').modal({
						backdrop: 'static',
						keyboard: false
					})
						.one('click', '#delete', function (e) {
							deleteOnConfirm(th, url, id);

						});

				}
			});

		} else {

			if (confirm(message)) {
				deleteOnConfirm(th, url, id);
			}

		}

	}

	/* code for save and add button of Add Money slider */

	//add payment and another also
	$(document).on("click", "form#addpayment button.single_btn.greenbtn", function (e) {
		e.preventDefault();
		saveagain = 0;

		var isReloadable = <?php echo $CI->uri->segment(2) == 'accounts' ? 0 : 1; ?>;
		submitaddpaymentform(isReloadable);
		/* if($("#save_payment_type").val()=='edit'){
		submiteditpaymentform();
		
		}else{
		
		
		} */
		//addClientPayment('<?php //echo site_url('jobpayment/add/' . $JobRecord[0]['JobBaseID'] . '?param='); ?>'+$("#paramvalue").val(),$('.show_right_panel h1.panel_title').html().replace('Edit','Add'),APPENDPAYMENTELEMENT);


	});

	/*
	*****************************************************
	* View Job page script used for pdf option 			*
	*****************************************************
	*/

	$(function () {
		function openPrintWindow(url, name, specs) {
			var printWindow = window.open(url, name, specs);
			var printAndClose = function () {
				if (printWindow.document.readyState == 'complete') {
					clearInterval(sched);
					/*printWindow.print();   
					printWindow.close();   */
				}
			}
			var sched = setInterval(printAndClose, 500);
		};
		jQuery(document).ready(function ($) {
			$(".test").on("click", function (e) {
				var myUrl = $(this).attr('data-url');
				e.preventDefault();
				openPrintWindow(myUrl, "to_print", "scrollbars=yes,width=1600,height=1600,_blank");
			});
		});
	});



	function pdf_option(val) {

		$("#OptionEmail").hide();

		if (val == 'view') {

			var d = new Date();

			var myUrl = '<?php echo site_url('jobs/viewjob/' . $JobBaseID . '?print=yes'); ?>';

			var name = "to_print";

			var specs = 'scrollbars=yes,width=1600,height=1600,_blank';

			var printWindow = window.open(myUrl, name + d.getTime(), specs);

			var printAndClose = function () {

				if (printWindow.document.readyState == 'complete') {

					clearInterval(sched);

				}

			}

			var sched = setInterval(printAndClose, 500);

		}

		if (val == 'download') {

			var myUrl = '<?php echo site_url('jobs/viewjob/' . $JobBaseID . '?print=yes&option=download'); ?>';

			window.location.href = myUrl;

		}

		if (val == 'email') {

			$("#OptionEmail").show();

			$("#OptionEmailSend").show();

		}

		setTimeout(function () {

			$('#jobCapperPrintOption').prop('selectedIndex', 0);

		}, 1000);

	}



	// google.charts.setOnLoadCallback(drawPie);

	// function drawPie() {



	// var data = google.visualization.arrayToDataTable([
	// ['Category', 'Cost', { role: "style" }],

	// <?php echo ($CompanyOverhead >= 0 ? "['Overhead'," . $CompanyOverhead . ", '']," : '') ?>
	// <?php echo ($VendorTotalPayment >= 0 ? "['Materials'," . $VendorTotalPayment . ", '']," : '') ?>
	// <?php echo ($SubContractorTotalPayment >= 0 ? "['Labor'," . $SubContractorTotalPayment . ", '']," : '') ?>
	// <?php echo ($MiscellaneousPaymentTotal >= 0 ? "['Misc.'," . $MiscellaneousPaymentTotal . ", '']," : '') ?>
	// <?php echo ($TotalRepCommission >= 0 ? "['Sales'," . $TotalRepCommission . ", '']," : '') ?>
	// <?php echo ($CompanyShareProfit >= 0 ? "['Profit'," . $CompanyShareProfit . ", '']," : '') ?>
	// ]);

	// var options = {
	// title: 'Expenses to Date',
	// is3D: true,
	// };
	// //The below line actives the pie chart instead of columns.
	// //var chart = new google.visualization.PieChart(document.getElementById('piechart_3d'));
	// //chart.draw(data, options);

	// }

	// /* Stacked Column Chart */
	// google.charts.setOnLoadCallback(drawStacked);

	// function drawStacked() {


	// var data = google.visualization.arrayToDataTable([
	// ['Expenses', 'Overhead', 'Materials', 'Labor', 'Misc.', 'Sales',
	// 'Profit', { role: 'annotation' } ],
	// ['Job Costs', 
	// <?php echo ($CompanyOverhead == '' ? '0' : $CompanyOverhead) ?>,
	// <?php echo ($VendorTotalPayment == '' ? '0' : $VendorTotalPayment) ?>,
	// <?php echo ($SubContractorTotalPayment == '' ? '0' : $SubContractorTotalPayment) ?>,
	// <?php echo ($MiscellaneousPaymentTotal == '' ? '0' : $MiscellaneousPaymentTotal) ?>,
	// <?php echo ($TotalRepCommission == '' ? '0' : $TotalRepCommission) ?>,
	// <?php echo ($CompanyShareProfit == '' ? '0' : $CompanyShareProfit) ?>,
	// ''],
	// ]);

	// var view = new google.visualization.DataView(data);
	// view.setColumns([0, 1, 2, 3, 4, 5, 6]);


	// var options = {
	// width: 600,
	// height: 400,
	// legend: { position: 'top', maxLines: 5 },
	// bar: { groupWidth: '75%' },
	// isStacked: false,
	// pieSliceText: 'label',
	// };

	// /*  var chart = new google.visualization.ColumnChart(document.getElementById("columnChart"));
	// chart.draw(view, options); */

	// }



	/* used for add invoice in invoice tab in view job page. */


	function new_invoice(urls, title, appendId) {
		save_invoice = 1;

		showRightSlide();
		$('.show_right_panel h1.panel_title').text(title);

		$.ajax({
			url: urls,
			type: "get",
			async: false,
			success: function (data) {
				if (data == '') {
					window.location.href = "<?php echo base_url() ?>login";
					return false;
				}

				$('#loading-jobcapper-slide').fadeOut(1000);
				$('#crewSectionAdd').hide();
				var result = $.parseHTML(data);
				var html = $(result).find('#add_venderpage').html();
				$('.show_right_panel div.container').remove();
				if ($('.empty_row_payment').length > 0) {
					$('.empty_row_payment').remove();
				}
				$('.panel_title').after(html);
				$(".slider_txt input,.slider_txt select,.slider_txt textarea").focus(function () {
					$(this).closest('.slider_content_row').addClass("focused");
				});
				$(".slider_txt input,.slider_txt select,.slider_txt textarea").blur(function () {
					$(this).closest('.slider_content_row').removeClass("focused");
				});
				$(".accordion").accordion({
					collapsible: true,
					autoHeight: false,
					animated: 'swing',
					changestart: function (event, ui) {
						child.accordion("activate", false);
					},
					activate: function (event, ui) {
						var scrollTop = $(".accordion").scrollTop();
						if (!ui.newHeader.length) return;
						var top = $(ui.newHeader).offset().top;
						$("html,body").animate({
							scrollTop: scrollTop + top - 35
						}, "fast");

					}
				});
				$('.mobile_only_table .table_head_parent .table_row .table_head').each(function () {
					var currentThIndex = $(this).index();
					var currentThText = $(this).text();
					var elemnt = parseInt(currentThIndex) + 1;
					$(".mobile_only_table .table_data_parent .table_row .table_data:nth-child(" + elemnt + ")").append("<span class='responsive_headings'>" + currentThText + "</span>");
				});

				if (appendId == 'jobViewClientPayment') {
					if ($("#payment_type").val() == '<?php echo PAYMENT_TYPE_CHECK; ?>') {
						$("#Account_auto_id").val(<?php echo $UndepositedID; ?>);
					}
				}


				recitype = selectPayCategory(appendId);

				$("#recipient").find("option.misc_data").hide();
				$("#recipient").find("option." + recitype + "data").show();


				$("#splitcheck").click(function () {

					if ($(this).is(':checked')) {
						$("#splitcheckoption").show();
					} else {
						$("#splitcheckoption").hide();
					}

				});

				var mainjobid = $("#main_job_id").val();

				$("#jobamount").html(sumjq('.jobamount' + mainjobid));
				$("#totalamount").html(sumjq('.totalamount'));


				$('#jobCapperJoballchecknum').click(function () {
					$("#myModal_allchecknum_Option").modal('show');

				});

				$('.tbl-accordion-nested').each(function () {

					var thead = $(this).find('thead');
					var tbody = $(this).find('tbody');

					tbody.hide();
					thead.click(function () {
						tbody.slideToggle();
					})
				});

				//datepicker
				$('.datepicker_field_input').datepicker({
					changeYear: true,

				});
				//datepicker_field
				$(".datepicker_field").click(function () { $('.datepicker_field_input').datepicker().datepicker("show"); });
				//$(".datepicker_field:last").click(function(){ $('.datepicker_field_input:last').datepicker().datepicker( "show" );});

				$("#payment_date_add").datepicker();
				$("#payment_date_add").datepicker("option", "dateFormat", "m/d/y");
				$("#payment_date_edit").datepicker();
				$("#payment_date_edit").datepicker("option", "dateFormat", "m/d/y");
				$("#payment_date_add").datepicker('setDate', new Date());
				$('.viewJobTopHeader').find('.heading-type-main').remove();
				$('.mrgnnHeadtitle').remove();
				$('form#addpayment a#row_modal_1').attr('data-target', 'myModal_1_sales');
				$('form#addpayment a#jobCapperJoballchecknum').attr('data-target', 'myModal_allchecknum_Option');
				$('#Account_auto_id').parents('.slider_content_row').prev().show();
				$('#Account_auto_id').parents('.slider_content_row').prev().prev().show();


				$("input[name='expense_account_id']").val('Contract Labor');
				$('#Account_id').val('<?php echo PAYMENT_CATEGORY_DEFAULT_SUBCONTROCTOR_PAYMENT_ID; ?>');
				if ($(".perMask").length) {
					$(".perMask").maskMoney({ thousands: '', decimal: '.', allowZero: true, suffix: ' %' });
				}
				if ($(".curMask").length) {
					$(".curMask").maskMoney({ thousands: ',', decimal: '.', allowZero: true, prefix: ' $' });
				}
				if ($(".phone_number").length) {
					$(".phone_number").mask("(999)-999-9999");
				}

				//$('#amount').focus(); 
				$('#recipient').focus();
				$('#sales_person').autocomplete({
					source: function (request, response) {
						$.ajax({
							url: '<?php echo site_url('jobpayment/sales_person_autocomplete'); ?>',
							dataType: "json",
							method: 'post',
							data: {
								sales_person_name: request.term,
							},
							success: function (data) {
								response($.map(data, function (item) {
									return {
										label: item.PersonName,
										value: item.PersonName,
										data: item
									}
								}));
							}
						});
					},
					autoFocus: true,
					minLength: 0,
					select: function (event, ui) {
						$('#recipient').val(ui.item.data.PersonID);
					}
				});
			}
		});

	}



	/* used for search by client, job number in job view page. */
	function getJobforViewJob() {

		$.ajax({
			url: '<?php echo site_url('jobs/FindJobByClient'); ?>',
			dataType: "json",
			method: 'post',
			data: $("#search").serialize(),
			success: function (data) {
				if (data.action == 'redirect') {
					location.href = '<?php echo site_url('view-job/'); ?>/' + data.jobbaseid;
				} else if (data.action == 'popup') {
					$('#myModal_client_Jobs').html(data.jobcontent).modal();
				} else {
					alert('Record not found');
				}

			}
		});
	}


	/* used in view job page for update button. */
	function updatejobstatus(jobid) {

		$.ajax({

			type: "POST",

			url: "<?php echo site_url('jobs/updatejobstatus'); ?>",

			data: { job_id: jobid, status_id: $("#jobStatus_ID").val() },

			dataType: "json",

			success: function (resp) {

				if (resp == 1) {

					//jQuery("#capjob_div").show();

					jQuery("#capjob_div").html("Status updated successfully").show();;

					setTimeout(function () { jQuery("#capjob_div").hide(); }, 3000);



					if ($("#jobStatus_ID").val() != '<?php echo JOB_STATUS_CAPPED; ?>') {

						jQuery("#capjobshow").html('Not Capped').show();;

					} else {

						jQuery("#capjobshow").html('<?php echo 'Job Capped ' . mdate($CI->config->item('dateFormatString'), strtotime(date('Y-m-d'))); ?>').show();;

					}

				} else {

					$('#capjob_div').html('Cap job not updated').show();

					setTimeout(function () { jQuery("#capjob_div").hide(); }, 3000);
				}

			}

		})
	}

	function update_job_with_cap() {

		if ($('#job_cap_date_form #cap_create_date').val() == '') {

			alert('Please select date');

			return false;

		}

		$.ajax({

			type: "POST",

			url: "<?php echo site_url('jobs/updateCapjobView'); ?>",

			data: $('#job_cap_date_form').serialize(),

			dataType: "json",

			success: function (resp) {

				if (resp == 1) {

					//jQuery("#capjob_div").show();

					jQuery("#jobStatus_ID").val(8);

					jQuery("#capjobshow").html('Job Capped ' + $('#job_cap_date_form #cap_create_date').val()).show();

					//window.location.reload();

					$('#ajax_cap_date_form').modal('hide');

				} else {

					$('#capjob_div').html('Cap job not updated').show();

					setTimeout(function () { jQuery("#capjob_div").hide(); }, 3000);

				}

			}

		});

	}

	/* code used for search icon in slider. */
	var maintr = '';

	/* 
		@Developer: Ahan
		@Method: from customjs.php
		@Params: type
		@Creation Date: 2/1/2018
		@Description: add condition for invoice and estimant.
	*/
	function getJobs(tsd, payid, section, type = '') {

		var job_status = '';
		if ($('#job_status_modal').length) {
			var job_status = $('#job_status_modal').find('option:selected').val();
		}

		/* if($('#job_status_modal_popup').length){
			 var job_status = $('#job_status_modal_popup').find('option:selected').val();
		 }*/

		var client_id = '';
		if ($('#client_id').length) {
			var client_id = $('#client_id').val();
		}

		maintr = tsd;

		$.ajax({
			type: "POST",
			url: "<?php echo site_url('dashboard/getBrowseJobs'); ?>",
			data: { 'search_job_status': job_status, 'search_client_id': client_id, 'payid': payid, section: section, 'type': type },
			success: function (resp) {

				if ((type == '<?php echo $CI->config->item("invoice"); ?>') || (type == '<?php echo $CI->config->item("estimant"); ?>')) {
					$('#load_Jobs_By_InvoiceEstimant').html(resp).modal();
				} else {
					$('#myModal_Browse_Jobs').html(resp).modal();
				}



				$('#Search_popup').click(function () {
					getJobs('new', '', '', type);
				});


				$('.job_client_popup').autocomplete({

					source: function (request, response) {

						$.ajax({

							url: '<?php echo site_url('jobs/auto_complete_client'); ?>',

							dataType: "json",

							method: 'post',

							data: {

								job_client: request.term,

							},

							success: function (data) {

								response($.map(data, function (item) {

									return {

										label: item.Name,

										value: item.Name,

										data: item
									}
								}));
							}
						});
					},

					autoFocus: true,
					minLength: 0,
					select: function (event, ui) {
						$('.job_client_popup').val(ui.item.data.Name);
						$('.client_id').val(ui.item.data.ClientID);
					},

					change: function (event, ui) {
						if (ui.item === null) {
							$('.client_id').val('');
						}
					}
				});

				$(".job_client_popup").on("keyup change", function () {
					var client_name = this.value;

					if (client_name.length < 1) {
						$('.client_id').val('');
					}
				});
			}
		});
	}




	function browseInvoiceItems(isSearch = '') {

		var invoice_item_search = '';
		if ($('#invoice_item_search').length) {
			var invoice_item_search = $('#invoice_item_search').val();
		}
		var invoice_item_id = '';
		if ($('#invoice_item_id').length) {
			var invoice_item_id = $('#invoice_item_id').val();
		}
		var invoice_category_id = '';
		if ($('#selected-cat').attr('data-id') != '') {
			var invoice_category_id = $('#selected-cat').attr('data-id');
		}
		if (isSearch != 'search') {
			$('#loading-jobcapper').show();
		}
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('invoices/browseInvoiceItems'); ?>",
			data: { 'invoice_item_search': invoice_item_search, 'invoice_item_id': invoice_item_id, 'invoice_category_id': invoice_category_id },
			success: function (resp) {
				if (isSearch != 'search') {
					$('#loading-jobcapper').hide();
				}
				$('#myModal_Browse_InvoiceItems').html(resp).modal();
				$('#searchInvoiceItems').click(function () {

					$("#all_items tr").hide();
					$("#all_items tr#item_loading_image").show();
					browseInvoiceItems('search');
				});

				$('#categorySelection').on('change', function () {

					$("#all_items tr").hide();
					$("#all_items tr#item_loading_image").show();
					/*if($( this ).val() != ""){
						$("#selected-cat").html($("#categorySelection option:selected").text());
					}else{
						$("#selected-cat").html("-");
					}*/
					$("#selected-cat").attr('data-id', $(this).val());
					browseInvoiceItems('search');
				});
				
			}   
		});   
	}
	function browseInvoiceCategories(isSearch = '') {

		var invoice_category_search = '';
		if ($('#invoice_category_search').length) {
			var invoice_category_search = $('#invoice_category_search').find('option:selected').val();
		}
		var invoice_category_id = '';
		if ($('#invoice_category_id').length) {
			var invoice_category_id = $('#invoice_category_id').val();
		}
		if (isSearch != 'search') {
			$('#loading-jobcapper').show();
		}
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('invoices/browseInvoiceCategories'); ?>",
			data: { 'invoice_category_search': invoice_category_search, 'invoice_category_id': invoice_category_id },
			success: function (resp) {
				if (isSearch != 'search') {
					$('#loading-jobcapper').hide();
				}
				$('#myModal_Browse_InvoiceCategories').html(resp).modal();
				$('#searchInvoiceCategories').click(function () {
					$("#all_categories tr").hide();
					$("#all_categories tr#category_loading_image").show();
					browseInvoiceCategories('search');
				});
				$('.invoice_category_search').autocomplete({
					source: function (request, response) {
						$.ajax({
							url: '<?php echo site_url('invoices/auto_complete_categories'); ?>',
							dataType: "json",
							method: 'post',
							data: {
								search_terms: request.term,
							},
							success: function (data) {
								response($.map(data, function (item) {
									return {
										label: item.Name,
										value: item.Name,
										data: item
									}
								}));
							}
						});
					},

					autoFocus: true,
					minLength: 0,
					select: function (event, ui) {
						$('.invoice_category_search').val(ui.item.data.Name);
						$('.invoice_category_id').val(ui.item.data.ID);
					},
					change: function (event, ui) {
						if (ui.item === null) {
							$('.invoice_category_id').val('');
						}
					}
				});

				$(".invoice_category_search").on("keyup change", function () {
					var client_name = this.value;

					if (client_name.length < 1) {
						$('.invoice_category_id').val('');
					}
				});
			}
		});
	}

	function EmailInvoice(email = '') {
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('invoices/browseInvoiceCategories'); ?>",
			data: { 'invoice_category_search': invoice_category_search, 'invoice_category_id': invoice_category_id },
			success: function (resp) {
				if (isSearch != 'search') {
					$('#loading-jobcapper').hide();
				}
				$('#myModal_Browse_InvoiceCategories').html(resp).modal();
				$('#searchInvoiceCategories').click(function () {
					$("#all_categories tr").hide();
					$("#all_categories tr#category_loading_image").show();
					browseInvoiceCategories('search');
				});
				$('.invoice_category_search').autocomplete({
					source: function (request, response) {
						$.ajax({
							url: '<?php echo site_url('invoices/auto_complete_categories'); ?>',
							dataType: "json",
							method: 'post',
							data: {
								search_terms: request.term,
							},
							success: function (data) {
								response($.map(data, function (item) {
									return {
										label: item.Name,
										value: item.Name,
										data: item
									}
								}));
							}
						});
					},

					autoFocus: true,
					minLength: 0,
					select: function (event, ui) {
						$('.invoice_category_search').val(ui.item.data.Name);
						$('.invoice_category_id').val(ui.item.data.ID);
					},
					change: function (event, ui) {
						if (ui.item === null) {
							$('.invoice_category_id').val('');
						}
					}
				});

				$(".invoice_category_search").on("keyup change", function () {
					var client_name = this.value;

					if (client_name.length < 1) {
						$('.invoice_category_id').val('');
					}
				});
			}
		});
	}

	function pdf_option_jobs(val) {
		if (val == 'viewjobprint') {

			var myUrl = '<?php echo site_url('viewprintjobs/'); ?>';

			var recipient = $("#addpayment #recipient option:selected").text();
			var sales_person = $("#addpayment #sales_person").val();
			var payment_date_add = $("#addpayment #payment_date_add").val();
			var amount = $("#addpayment #amount").val();
			var check = $("#addpayment #check").val();
			var note = $("#addpayment textarea#note").val();
			var paramvalue = $("#addpayment #paramvalue").val();

			$.ajax({
				type: "POST",
				url: myUrl,
				data: {
					recipient: recipient,
					payment_date_add: payment_date_add,
					amount: amount,
					check: check,
					note: note,
					paramvalue: paramvalue,
					sales_person
				},
				success: function (resp) {
					window.open(resp, '_blank');
				}
			});
		}

		if (val == 'email') {
			return false;
		}
	}


	$(document).ready(function () {


		/* search invoices form submit */
		$("form#search-invoice").submit(function (event) {
			event.preventDefault();
			$("#loading_image_invoices").show();
			$("#invoices_inner").hide();
			$.ajax({
				url: "<?php echo site_url('jobs/FindInvoices'); ?>",
				method: 'post',
				data: $("form#search-invoice").serialize(),
				success: function (data) {
					$("#loading_image_invoices").hide();
					$("#invoices_inner").show();
					$("#invoices_inner").html(data);
				}
			});
		});
		//save note click event
		$("#AddNewNote").click(function (e) {

			var dt = new Date();

			var h = dt.getHours();

			var m = dt.getMinutes();

			var Ntime = (h > 12) ? (h - 12 + ':' + m + ' PM') : (h + ':' + m + ' AM');

			$('#error_msg_note_add').text('');

			var JobNoteVal = $("#JobNote_ADD").val()

			var JobNoteJobID = $("#JobNoteJobID").val();

			var dateNote = '<?php echo date("m/d/y"); ?>';

			var TimeNote = Ntime;

			var UploadBy = '<?php echo $CI->session->userdata('user_name'); ?>';

			if (JobNoteVal == '' || JobNoteJobID == '' || dateNote == '') {

				$('#error_msg_note_add').text('Please enter note');

				return false;

			}



			//ajax section

			$.ajax({

				type: "POST",

				url: "<?php echo site_url('jobs/addnote'); ?>",

				data: { JobNoteVal: JobNoteVal, JobNoteJobID: JobNoteJobID },

				dataType: "json",

				success: function (resp) {

					$('#NoteTable tbody #Note_TR_No_Notes').remove();

					$('#NoteTable').append('<tr id="Note_TR_' + resp + '"><td width="25%"><div id="Note_' + resp + '">' + JobNoteVal + '</div><input type="hidden" id="NoteValue_' + resp + '" name="NoteValue_' + resp + '" value="' + JobNoteVal + '"></td><td width="16%">' + dateNote + '</td><td width="16%">' + TimeNote + '</td><td width="17%">' + UploadBy + '</td><td width="26%"><a onclick="edit_job_note(' + resp + ');" href="javascript:void(0)"><span class="fa fa-edit table_ico yellow_ico"></span></a> <a onclick="delete_job_note(' + resp + ');" href="javascript:void(0)" ><span class="fa fa-close table_ico red_ico"></span></td></tr>');

					hideRightSlide();

					$('#JobNote_ADD').val(' ');

					hideSlideAll();

				}

			});

		});

	});

	$(document).ready(function () {
		//btn update note
		$("#btnSubmitNote").click(function (e) {
			var JobNoteVal = $("#JobNote").val()
			var job_note_id_update = $("#JobNoteID").val();
			if (JobNoteVal == '' || job_note_id_update == '') {
				$('#error_msg_note_edit').text('Please enter note');
				return false;
			}

			//ajax section
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('jobs/updatenote'); ?>",
				data: { JobNoteVal: JobNoteVal, job_note_id: job_note_id_update },
				dataType: "json",
				success: function (resp) {
					$("#Note_" + job_note_id_update).html(JobNoteVal + '<input type="hidden" id="NoteValue_' + job_note_id_update + '" name="NoteValue_' + job_note_id_update + '" value="' + JobNoteVal + '">');
				}
			});
			hideRightSlide();
			hideSlideAll();
		});
	});

	//delete job note icon
	function delete_job_note(note_id) {
		if (confirm("Are you sure you want to delete this note?")) {
			var job_note_id = note_id;
			$.ajax({
				type: "POST", url: "<?php echo site_url('jobs/deletenote'); ?>",
				data: { job_note_id: note_id },
				dataType: "json",
				success: function (resp) {
					var count = $('#NoteTable tbody').children().length;
					if (count == 1) {
						$('#NoteTable').append('<tr id="Note_TR_No_Notes"><td colspan="3"> No Notes Found</td></tr>');
					}
					$("#Note_TR_" + note_id).remove();
				}
			});
		}
		return false;
	}

	//add crew member ajax functionality
	function addCrewMember(formData) {
		$.ajax({
			type: 'post',
			url: jobCapperBaseUrl + 'jobs/addCrewMember',
			data: formData,
			cache: false,
			contentType: false,
			processData: false,
			datatype: 'text/html',
			success: function (response) {
				if (response) {
					hideRightSlide();
					$('#SuccessAddCrew').text(response).fadeOut(2000);
					//alert("Hello");
					getCrewListHtml();
				}
			}
		});
	}


	//get crew list html ajax functionality
	function getCrewListHtml() {
		var currentJobBase = '<?php echo $CI->uri->segment(2) ?>';
		$.ajax({
			url: jobCapperBaseUrl + 'jobs/getAllJobAssignment/' + currentJobBase,
			datatype: 'text/html',
			success: function (response) {
				console.log(response);
				if (response) {
					$('#crewListTableBody').html(response);
				}
			}
		});
	}


	function updateJobHours(table, id, v, field) {
		console.log($(field).val());

		if (IsNumeric(v) || v == '') {
			//$( "#jobhour"+id ).removeClass( "error_validation" );
			$(field).removeClass("error_validation");

			$.ajax({
				type: "POST",
				url: "<?php echo base_url() ?>jobs/updateJobHours",
				datatype: 'text/html',
				data: { 'table': table, 'id': id, 'val': v },
				success: function (response) {

				}
			});
		} else {

			$(field).addClass("error_validation");
		}
	}

	function submitaddinvoiceform() {

		var slideTitle = $('.panel_title').text();
		var paymentSubmitType = '';

		if ($("#save_payment_type").val() == 'edit') {
			var url = $('#addInvoice').attr('action').replace('add', 'edit');
		} else {
			var url = $('#addInvoice').attr('action');
		}
		var url = url + '/' + $("#maininvoice_id").val();
		//alert(url);return false;

		//alert($('#addInvoice').parsley().validate());
		if ($('#addInvoice').parsley().validate()) {

			if (save_invoice == 0) {
				return false;
			}
			save_invoice = 0;

			$.ajax({
				url: url,
				type: "post",
				dataType: "json",
				data: $('#addInvoice').serialize() + "&paymentSubmitType=" + paymentSubmitType,
				success: function (data, textStatus, xhr) {
					/* if(data!=''){
					alert(data);
					}else */
					if (xhr.status == 200) {

						//getInvoices(data.payment_id);
						//getClientPayments(JOBID,'invoice');
						getPaymentsAjax(JOBID, 'invoice');
						if (saveagain == 1) {
							hideRightSlide();
						}
					}
				}
			});
		}

	}
	//add payment and another also
	$(document).on("click", "form#addInvoice button.single_btn.greenbtn", function (e) {

		e.preventDefault();
		saveagain = 0;
		submitaddinvoiceform();

		//addClientPayment('<?php //echo site_url('jobpayment/add/'.$JobRecord[0]['JobBaseID'].'?param=');?>'+$("#paramvalue").val(),$('.show_right_panel h1.panel_title').html().replace('Edit','Add'),APPENDPAYMENTELEMENT);

		new_invoice('<?php echo site_url('jobs/addinvoice/' . $JobRecord[0]['JobBaseID']); ?>', 'Add Invoice', 'jobViewClientPayment');

	});


	/* function used for Add Invoice slider's print button. */
	function pdf_option_invoice(invoiceid) {

		if (invoiceid == 'print') {
			$('#addInvoice').attr('action', '<?php echo site_url('jobs/printinvoice/'); ?>');
			$('#print_action').val('print_data');
			$('#addInvoice').submit();

			return true;
		}

		var d = new Date();
		var myUrl = '<?php echo site_url('jobs/printinvoice/'); ?>/' + invoiceid;
		var name = "to_print";
		var specs = 'scrollbars=yes,width=1600,height=1600,_blank';
		var printWindow = window.open(myUrl, name + d.getTime(), specs);
		var printAndClose = function () {
			if (printWindow.document.readyState == 'complete') {
				clearInterval(sched);
			}
		}
		var sched = setInterval(printAndClose, 500);

	}

	var method_name = '<?php echo $CI->uri->segment(2) ?>';

	if (method_name === 'subscription_report') {

		$(document).ready(function () {

			$('#site_search_form').attr('action', '<?php echo site_url("administration/subscription-report"); ?>');

		});
	}


	$(document).ready(function () {

		var report_repname = "<?php echo $CI->input->post('sales_person'); ?>";
		if (report_repname && $('#report_repname').length) {

			$('#report_repname').val($('#sales_person option:selected').text().trim());

		}

		var _report_repname = "<?php echo $CI->input->get('report_repname'); ?>";
		if (_report_repname && $('#sales_person').length) {

			$("#sales_person option").each(function () {
				if ($(this).text().trim() == _report_repname.trim()) {
					$(this).attr('selected', 'selected');
				}
			});

		}

		// var jobStatus = "<?php echo $CI->input->post('jobStatus'); ?>";	    
		// if(jobStatus && $('#job_status_modal').length){
		// 	//alert($('#job_status_modal').val());
		// 	$('#job_status_modal').val(jobStatus.trim());
		//   	//alert($('#job_status_modal').val());
		// }
	});



	$(document).ready(function (e) {

		hideSlideAll();//hide all slides
		getClientPayments(JOBID, 'client');
		getMaterialPayments(JOBID, 'material');
		getLaborPayments(JOBID, 'labor');
		getMiscPayments(JOBID, 'misc');
		getSalesPayments(JOBID, 'salesrep');
		getManagerPayments(JOBID, 'manager');
		getPaymentsAjax(JOBID, 'invoice');


		//add note click event
		$(".right_panel_trigger").click(function () {
			showRightSlide();
			$('.show_right_panel h1.panel_title').text('Add Note');
			$('#noteSectionSlideAdd').show();
		});

		//close slide section
		$(".right_panel_close_trigger").click(function () {
			hideRightSlide();
			hideSlideAll();
		});


		//upload form add document
		$("#uploadForm").on('submit', (function (e) {
			e.preventDefault();
			var nme = document.getElementById("jobViewDocFile");

			if (nme.value.length < 4) {
				$('#error_msg_document_add').text('Please select document!');
				return false;
			}
			var jobDocument = $("#jobViewDocFile").val();
			var extension = jobDocument.split('.').pop().toUpperCase();
			if (extension != "DOC" && extension != "XLS" && extension != "CSV" && extension != "DOCX" && extension != "PDF" && extension != "XLSX" && extension != "PNG" && extension != "JPG" && extension != "GIF" && extension != "JPEG") {
				$('#error_msg_document_add').text('Invalid File Type!');
				return false;
			}

			//ajax
			$.ajax({
				url: "<?php echo site_url('jobs/upload_document'); ?>",
				type: "POST",
				data: new FormData(this),
				contentType: false,
				cache: false,
				processData: false,
				success: function (data) {
					$('#DocumentTable tbody #Document_TR_No_Documents').remove();
					$('#DocumentTable').append(data);
					hideRightSlide();
					hideSlideAll();
				}
			});
		}));


	});


	function addjob_inslider(jid, jname, clientname, payid) {
		$(".curMask").maskMoney({ thousands: ',', decimal: '.', allowZero: true, prefix: ' $' });
		var tblrow = '<div class="text-center payment_slide_row">\
	<div class="col-md-33 col-xs-33"> \
	<span class="title_job">Job:</span> <span class="title_job_id">'+ jname + ' </span>  <span class="nameClientPayment">' + clientname + '</span> \
	</div>\
	<div class="col-md-33 col-xs-33 refundStatusShow"> \
	<input name="refund[]['+ jid + ']" id="refund_' + jid + '" value="1" type="checkbox"  tabindex="-1"> \
	</div>\
	<div class="col-md-33 col-xs-33 sectionPaymnetMode"> \
	<a href="javascript:void(0)" id="open_modal_popup" class="open_modal_popup colorblack table_ico fa fa-search green_ico" onclick="getJobs(this,null)" tabindex="-1"></a>  <a href="javascript:void(0)" class="open_modal_popup colorblack fa fa-close table_ico red_ico" onclick="removethisrow(this)"  tabindex="-1"></a><a href="<?php echo site_url('view-job/'); ?>/'+ jid + '" tabindex="-1" ><img class="view_job_img" src="<?php echo site_url(''); ?>/themes/default/assets/images/30x30.jpg" width="30" height="30"></a>\
	</div>\
	<div class="col-md-100 col-xs-100 secondRowSection">  \
	<div class="slider_txtfield newSlideField"><label>CATEGORY:</label> <select  name="Account_id[]['+ jid + ']" class="form-control  select_dropdown paymentcategory_dropdown parsley-error" data-parsley-required="true">' + $('#slider_category_field_data').html() + '</select></div>\
	<div class="slider_txtfield amounttextfield" id="jobamount'+ jid + '"> <input class=" amount_text form-control curMask jobamount' + jid + ' totalamount " name="amount[][' + jid + ']" id="amount_' + jid + '" value="$0.00" type="text"  onclick="calulateamount(' + jid + ')" onblur="calulateamount(' + jid + ')" onkeyup="calulateamount(' + jid + ')" ><input name="addamount[][' + jid + ']" value="' + payid + '" type="hidden"></div>\
	</div>\
</div>';

		console.log($('.payment_slider_form_div div:last-child').html());

		if (maintr == 'new') {
			$('.cstm_tbl2').find("div.payment_slide_row:last-child").after(tblrow);
		} else if (maintr.lenght > 0) {
			$(maintr).parent().parent().after(tblrow);
			$(maintr).parent().parent().remove();
		}
		if ($(".curMask").length) {
			$(".curMask").maskMoney({ thousands: ',', decimal: '.', allowZero: true, prefix: ' $' });
		}

	}

	function findUniqueID(itemId) {
		var alreadyExists = $('.invoiceItemSlider').find("#itemId_" + itemId).length;
		if (alreadyExists >= 1) {
			itemId = parseInt(itemId) + 1;
			var alreadyExists2 = $('.invoiceItemSlider').find("#itemId_" + itemId).length;
			if (alreadyExists >= 1) {
				itemId = findUniqueID(itemId);
			}
		}
		return itemId;
	}

	function addItemsInslider(itemId, code, description, per, price, type) {
		var actualItemId = itemId;

		if ($('table#slider_table tbody').hasScrollBar()) {
			if (!$('table#slider_table').hasClass('fixed_header_scrollbar')) {
				$('table#slider_table').addClass('fixed_header_scrollbar');
			}
		} else {
			$('table#slider_table').removeClass('fixed_header_scrollbar');
		}

		var alreadyExists = $('.invoiceItemSlider').find("#itemId_" + itemId).length;
		var trlength = $('.invoiceItemSlider').find("tr.no_result_found").length;
		var rowlength = $('.invoiceItemSlider').find("tr.middle_row").length;
		rowlength = rowlength - trlength + 1;

		itemId = findUniqueID(itemId);

		var priceVal = (price != '') ? '$' + price : '$0.00';
		var qtyMulAmount = (price != '') ? '$' + price : '$0.00';


		/*	
			@Developer: Ahan
			@Method: customjs.php
			@Params: 
			@Creation Date: 12/8/2018
			@Description: correct table structure with correct values which is dynamically created when click on select button on item popup
		*/

		var tblrow = '<tr class="middle_row" id="itemId_' + itemId + '"><td><input type="hidden" name="itemIdWithType[]" class="form-control" value="' + type +'_'+ actualItemId + '"></td>';

		tblrow += '<td><div class="slider_txt serial_no">' + rowlength + '</div><input type="hidden" name="item[]"  class="form-control" value="' + itemId + '" ></td>';

		tblrow += '<td><div class="slider_txt"><input maxlength="3" class="form-control quantity" data-parsley-type="number" type="text" name="qty[]" id="qty' + itemId + '" class="form-control" value="1" onchange = "calculateperinvoice(this)" onclick="calulateInvoiceAmount(this)" onblur="calulateInvoiceAmount(this)" onkeyup="calculateperinvoice(this); calulateInvoiceAmount(this)" data-parsley-required="true" ></div></td>';

		tblrow += '<td class="payment_category_column text-left"><div class="slider_txt">' + code + '<input type="hidden" id="code' + itemId + '" name="code[]" value="' + code + '" class="form-control"></div></td>';

		/*tblrow += '<td><div class="slider_txt"><input type="text" name="description[]" id="description'+itemId+'" class="form-control" value="'+description+'" data-parsley-required="true"></div></td>';*/

		tblrow += '<td><div class="slider_txt"><textarea type="text" name="description[]" id="description' + itemId + '" class="form-control  custom-textarea" rows="1" data-parsley-required="true">' + description + '</textarea></div></td>';

		tblrow += '<td><div class="slider_txt"><input maxlength="17" type="text" name="price[]" id="per' + itemId + '" class="curMask per_amount amount_text form-control" value="' + priceVal + '"  onchange = "calculateperinvoice(this)" onclick="calulateInvoiceAmount(this)" onblur="calulateInvoiceAmount(this)" onkeyup="calculateperinvoice(this);  calulateInvoiceAmount(this)" data-parsley-required="true" ></div></td>';

		tblrow += '<td class="text-left"><div class="slider_txt">' + per + '<input type="hidden" id="per' + itemId + '" name="per[]" value="' + per + '" class="form-control"></div></td>';

		tblrow += '<td><div class="slider_txt"><span id="tot_amt' + itemId + '">' + qtyMulAmount + '</span><input type="hidden" name="amount[]" id="amount' + itemId + '" class="curMask totalamountinvoice amount_text form-control" value="' + qtyMulAmount + '" onclick="calulateInvoiceAmount(this)" onblur="calulateInvoiceAmount(this)" onkeyup="calulateInvoiceAmount(this)" data-parsley-required="true" ></div></td>';

		tblrow += '<td class="firstcolwidth hidden_print"><a href="javascript:void(0)" class="fa fa-close delete_item table_ico red_ico open_modal_popup colorblack" onclick="remove_invoice_table_row(this);calulateInvoiceAmount(this)"></a></td>';

		tblrow += '</tr>';
		$('.invoiceItemSlider').find("tr.middle_row:last-child").after(tblrow);

		if (trlength == 1) {
			$('.invoiceItemSlider').find("tr.no_result_found").remove();
		}

		if ($(".curMask").length) {
			$(".curMask").maskMoney({ thousands: ',', decimal: '.', allowZero: true, prefix: ' $' });
		}

		calulateInvoiceAmount();
		//}


	}

	function showSelectedCategory(itemId, name) {
		$("#selected-cat").html(name);
		$("#selected-cat").attr('data-id', itemId);
		$('#myModal_Browse_InvoiceCategories').modal('hide');
	}

	$(document).ready(function () {

		$('#QuickAccountDelete').click(function () {
			balanceAccount = $("#total_account_balance_for_delete").val();


			if (parseInt(balanceAccount) > parseInt(0)) {
				alert("The balance must be 0.00 to delete an account");
				return false;
			}

			if (parseInt(balanceAccount) < parseInt(0)) {
				alert("The balance must be 0.00 to delete an account.your balance is negative ");
				return false;
			}
			name = $("#accountOptionID option:selected").text();
			if (confirm('Please confirm that you want to delete "' + name + '" Account')) {

				var accountNumberId = $('form#account_data_form_edit input#accountID').val();
				var accountId = '<?php echo $_GET["AccountID"]; ?>';
				if (accountId == '') {
					accountId = $('form#account_data_form_edit input#urlaccountid').val();
				}

				$.ajax({
					type: "POST",
					data: { account_id: accountId, accountNumberId: accountNumberId },
					url: "<?php echo site_url('payments/delete_account'); ?>",
					dataType: "json",
					success: function (data) {

						if (data.status == 'permanent') {
							alert('This is parmanent account can not delete this');
						} else {
							window.location.reload();
							$("#accountOptionID option[value='" + $("#accountID").val() + "']").remove();
							accountOption("All");
						}

					},

				});

				$('#ajax_account_form').modal('hide');
				jQuery(document).ajaxStart(function () {	  //show ajax indicator
					ajaxindicatorstart('loading data.. please wait..');
				}).ajaxStop(function () {	  //hide ajax indicator
					ajaxindicatorstop();
				});
			}
			//e.preventDefault();
		});

	});

	$(document).ready(function () {
		$(function () {
			function openPrintWindow(url, name, specs) {
				var printWindow = window.open(url, name, specs);
				var printAndClose = function () {
					if (printWindow.document.readyState == 'complete') {
						clearInterval(sched);
						/*printWindow.print();   
						printWindow.close();   */
					}
				}
				var sched = setInterval(printAndClose, 500);
			};
			jQuery(document).ready(function ($) {
				$(".test").on("click", function (e) {
					var myUrl = $(this).attr('data-url');
					e.preventDefault();
					openPrintWindow(myUrl, "to_print", "scrollbars=yes,width=1600,height=1600,_blank");
				});
			});
		});


		/*
			@Developer: Ahan
			@Method: from index.php
			@Params: queryString
			@Creation Date: 10/23/2018
			@Description: maintain previous filters.
		*/
		$('.editAction, .innerOfaction .fa-edit').click(function (e) {
			//e.stopPropagation();

			var queryString = window.location.search;
			if (queryString != '') {
				$.cookie("queryString", window.location.href);
			} else {
				$.cookie("fullUrl", window.location.href);
			}

			//window.location.href=$(this).attr('href');

			//return false;

		});


	});

	/*
		@Developer: Ahan
		@Method: from edit.php
		@Params: queryString
		@Creation Date: 10/23/2018
		@Description: maintain previous filters.
	*/

	$('document').ready(function () {
		$('.smallbtn.redbtn.btn-action').click(function (e) {
			e.stopPropagation();

			var queryString = $.cookie("queryString");

			if (queryString != undefined && queryString.trim() != '') {
				//$.cookie("queryString", "");
				//$.removeCookie("queryString");
				window.location.href = queryString.split('?')[0];
			} else {
				var fullUrl = $.cookie("fullUrl");
				//$.cookie("fullUrl", "");
				//$.removeCookie("fullUrl");
				window.location.href = fullUrl.split('?')[0];
			}

			return false;

		});
	});

	/*
		@Developer: Ahan
		@Method: from customjs.php
		@Params: 
		@Creation Date: 10/31/2018
		@Description: search filters working on enter button.
	*/
	$('document').ready(function () {
		(function () {
			var siteSearchStatus = false;
			$('.siteSearch #site_search_form select').on('change', function () {
				siteSearchStatus = true;
			});

			$(document).keypress(function (e) {
				if (e.which == 13) {
					if (siteSearchStatus) {
						$('.siteSearch #site_search_form .outrBtn_row #job_number_div button').click();
					}
				}
			});
		})();
	});


	function addjob_invoiceslider(jid, jname, payid, maintr) {
		$(".curMask").maskMoney({ thousands: ',', decimal: '.', allowZero: true, prefix: ' $' });
		//This Code Removed by Harish as per need and replace code text box as dropdown
		/*<td>'+jname+' </td>*/
		var tblrow = '<tr>\
				<td class="firstcolwidth"> <a class="table_ico fa fa-search green_ico" href="<?php echo site_url('view-job/'); ?>/'+ jid + '" tabindex="-1" ></a> <a href="javascript:void(0)" class="open_modal_popup colorblack" onclick="removethisinvoicerow(this)"  tabindex="-1">Remove</a>  </td>\
				<td>'+ jname + ' </td>\
				<td class="payment_category_column">  <div class="slider_txt"><input type="text" name="code[]" id="code'+ jid + '"></div></td>\
			  <td >	<div class="slider_txt"><input type="text" name="description[]" id="description"></div> </td>\
				<td><div class="slider_txt"><input class="form-control quantity" type="text" name="qty[]" id="qty'+ jid + '" onclick="calulateInvoiceAmount(this)" onblur="calulateInvoiceAmount(this)" onkeyup="calulateInvoiceAmount(this)" data-parsley-required="true" ></div></td>\
				<td><div class="slider_txt"><input class="curMask per_amount amount_text form-control" type="text" name="per[]" id="per'+ jid + '" value="$0.00" data-parsley-required="true" ></div></td>\
				<td><div class="slider_txt"><input class="curMask totalamountinvoice amount_text form-control" type="text" name="amount[]['+ jid + ']" id="amount' + jid + '" onclick="calulateInvoiceAmount(this)" onblur="calulateInvoiceAmount(this)" onkeyup="calulateInvoiceAmount(this)"  value="$0.00" data-parsley-required="true" ></div></td>\
				</tr>';

		//alert($('.cstm_tbl2 tr:last').length);
		if (maintr == 'new') {
			$('.cstm_tbl2 tr:last').after(tblrow);
		} else {
			$(maintr).parent().parent().after(tblrow);
			$(maintr).parent().parent().remove();
		}
		if ($(".curMask").length) {
			$(".curMask").maskMoney({ thousands: ',', decimal: '.', allowZero: true, prefix: ' $' });
		}


	}

	function getItemsByCategory(category_id) {

		$('#invoice_item_search').val('');

		<?php $loadPath = base_url() . 'assets/small-loading.gif'; ?>
		var loader = '<tr style="display:block;width:100%" id="item_loading_image"><td style="display:block;width:100%" colspan="5" class="text-center"><img src="<?php echo $loadPath; ?>" style="height:40px;" /></td></tr>';

		$('#tbl_invoice_items tbody#all_items').html(loader);

		$.ajax({
			url: '<?php echo site_url('invoices/getItemsByCategory'); ?>',
			type: 'post',
			data: { invoice_category_id: category_id },
			success: function (result) {
				if (result) {
					$('#tbl_invoice_items tbody#all_items').html(result);
				}
				else {
					var status = '<tr style="display:block;width:100%"><td style="display:block;width:100%" colspan="5">No Record Found</td></tr>';
					$('#tbl_invoice_items tbody#all_items').html(status);
				}
			}
		});
	}

	// Apply the category filter using ajax to the custom ietms tab
	function getCustomItemsByCategory(category_id) {

		$('#invoice_item_search').val('');

		<?php $loadPath = base_url() . 'assets/small-loading.gif'; ?>
		var loader = '<tr style="display:block;width:100%" id="item_loading_image"><td style="display:block;width:100%" colspan="5" class="text-center"><img src="<?php echo $loadPath; ?>" style="height:40px;" /></td></tr>';

		$('#tbl_invoice_custom_items tbody#all_items').html(loader);

		$.ajax({
			url: '<?php echo site_url('invoices/getCustomItemsByCategory'); ?>',
			type: 'post',
			data: { invoice_category_id: category_id },
			success: function (result) {
				if (result) {
					$('#tbl_invoice_custom_items tbody#all_items').html(result);
				}
				else {
					var status = '<tr style="display:block;width:100%"><td style="display:block;width:100%;text-align:center" colspan="5">No Record Found</td></tr>';
					$('#tbl_invoice_custom_items tbody#all_items').html(status);
				}
			}
		});
	}

	function getItemsByDescription() {

		$('#categorySelection').val('');

		<?php $loadPath = base_url() . 'assets/small-loading.gif'; ?>
		var loader = '<tr style="display:block;width:100%" id="item_loading_image"><td style="display:block;width:100%;text-align:center;" colspan="5" class="text-center"><img src="<?php echo $loadPath; ?>" style="height:40px;" /></td></tr>';

		$('#tbl_invoice_items tbody#all_items').html(loader);

		$.ajax({
			url: '<?php echo site_url('invoices/getItemsByDescription'); ?>',
			type: 'post',
			data: { invoice_item_search: $('#invoice_item_search').val() },
			success: function (result) {
				if (result) {
					$('#tbl_invoice_items tbody#all_items').html(result);
				}
				else {
					var status = '<tr style="display:block;width:100%"><td style="display:block;width:100%;text-align:center;" colspan="5">No Record Found</td></tr>';
					$('#tbl_invoice_items tbody#all_items').html(status);
				}
			}
		});
	}

	// Apply description filter using ajax to the custom ietms tab
	function getCustomItemByDescription(){
		$('#categorySelection').val('');

		<?php $loadPath = base_url() . 'assets/small-loading.gif'; ?>
		var loader = '<tr style="display:block;width:100%" id="item_loading_image"><td style="display:block;width:100%;text-align:center;" colspan="5" class="text-center"><img src="<?php echo $loadPath; ?>" style="height:40px;" /></td></tr>';

		$('#tbl_invoice_custom_items tbody#all_items').html(loader);

		$.ajax({
			url: '<?php echo site_url('invoices/getCustomItemsByDescription'); ?>',
			type: 'post',
			data: { invoice_item_search: $('#invoice_item_search').val() },
			success: function (result) {
				if (result) {
					$('#tbl_invoice_custom_items tbody#all_items').html(result);
				}
				else {
					var status = '<tr style="display:block;width:100%"><td style="display:block;width:100%;text-align:center;" colspan="5">No Record Found</td></tr>';
					$('#tbl_invoice_custom_items tbody#all_items').html(status);
				}
			}
		});
	}

	function loadMoreItems(obj) {
		if ($(obj).scrollTop() + $(obj).innerHeight() >= $(obj)[0].scrollHeight) {
			var total_present_data = $('#tbl_invoice_items tbody#all_items tr').length;
			if (total_present_data % 100 == 0) {

				<?php $loadPath = base_url() . 'assets/small-loading.gif'; ?>
				var loader = '<tr style="display:block;width:100%" id="item_loading_image"><td style="display:block;width:100%" colspan="5" class="text-center"><img src="<?php echo $loadPath; ?>" style="height:40px;" /></td></tr>';

				if ($('#tbl_invoice_items tbody#all_items #item_loading_image').length <= 0) {
					$('#tbl_invoice_items tbody#all_items').append(loader);
				}

				var category_id = $('#categorySelection').val();
				//var invoice_item_search = $('#invoice_item_id').val();
				var offset = $(obj).data('offset');

				$.ajax({
					url: '<?php echo site_url('invoices/getItemsByCategory'); ?>',
					type: 'post',
					//data: {invoice_category_id: category_id, offset: offset, invoice_item_search: invoice_item_search},
					data: { invoice_category_id: category_id, offset: offset },
					success: function (result) {
						if ($('#tbl_invoice_items tbody#all_items #item_loading_image').length > 0) {
							$('#tbl_invoice_items tbody#all_items #item_loading_image').remove();
						}
						$(obj).data('offset', parseInt(offset) + 100);
						if (result) {
							$('#tbl_invoice_items tbody#all_items').append(result);
						}
					}
				});

			}
		}
	}

	function prepare_statements_popup(data) {
		var list = '';
		data.forEach(function (item, index) {
			var active_class = '';
			if (index == 0) {
				active_class = 'class="custom-statement-active"';
			}
			list += '<li ' + active_class + ' data-id="' + item.id + '" data-company-id="' + item.company_id + '" data-title="' + item.title + '" data-message="' + item.message + '">' + item.title + '</li>';
		});

		return list;
	}

	function load_statements_popup() {
		$.ajax({
			url: '<?php echo site_url('invoices/getCustomStatements'); ?>',
			type: 'post',
			//data: {id: id},
			success: function (result) {
				var result = JSON.parse(result);
				if (result.length) {
					var result_string = prepare_statements_popup(result);
					$('ul#ul_custom_statements').html(result_string);
				} else {
					$('ul#ul_custom_statements').html("<li>No Statements Found.</li>");
				}
				$('.pop-main-div').show();
			}
		});

	}

	function save_custom_statements() {

		var title = $('#custom_statement_title').val();
		var message = $('#custom_statement_message').val();
		var id = $('#custom_statement_id').val();
		if (title.trim() == '') {
			alert('Title is required field.');
		} else if (message.trim() == '') {
			alert('Message is required field.');
		} else {
			$.ajax({
				url: '<?php echo site_url('invoices/loadCustomStatements'); ?>',
				type: 'post',
				data: { title: title, message: message, id: id },
				success: function (result) {
					load_statements_popup();
					$('#successMsg').text(result).show().delay(5000).fadeOut();
					$('#custom_statement_title').val('');
					$('#custom_statement_message').val('');
					$('#custom_statement_id').val('');
				}
			});
		}
	}

	function select_custom_statements() {
		var id = $('ul#ul_custom_statements li.custom-statement-active').data('id');
		var title = $('ul#ul_custom_statements li.custom-statement-active').data('title');
		var message = $('ul#ul_custom_statements li.custom-statement-active').data('message');

		$('#custom_statement_title').val(title);
		$('#custom_statement_message').val(message);
		$('#custom_statement_id').val(id);

		var message = $('ul#ul_custom_statements li.custom-statement-active').data('message');
		$('#note').val(message);
		$('.modal').modal('hide');
	}

	function add_custom_statements() {
	
	$('#custom_statement_title').val('');
	$('#custom_statement_message').val('');
	$('#custom_statement_id').val('');
	$("#custom_statement_title").focus();
}

	function edit_custom_statement() {
		var id = $('ul#ul_custom_statements li.custom-statement-active').data('id');
		var title = $('ul#ul_custom_statements li.custom-statement-active').data('title');
		var message = $('ul#ul_custom_statements li.custom-statement-active').data('message');

		$('#custom_statement_title').val(title);
		$('#custom_statement_message').val(message);
		$('#custom_statement_id').val(id);

		// $.ajax({
		// url: '<?php echo site_url('invoices/loadCustomStatements'); ?>',
		// type: 'post',
		// data: {title: title, message: message, id: id},
		// success: function(result){
		// alert(result);
		// }
		// });
	}

	function delete_custom_statement() {
		var id = $('ul#ul_custom_statements li.custom-statement-active').data('id');
		if (confirm("Are you sure you want to delete this message?")) {
			$.ajax({
				url: '<?php echo site_url('invoices/deleteCustomStatements'); ?>',
				type: 'post',
				data: { id: id },
				success: function (result) {
					load_statements_popup()
					//alert(result);
				}
			});
		}
	}

	(function ($) {
		$.fn.hasScrollBar = function () {
			return this.get(0).scrollHeight > this.height();
		}

	})(jQuery);

</script>