<?php include 'quickadd.php';

$CI =& get_instance();
// Accessing current class and method using the URI class
$currentClass = $CI->uri->segment(1);  // Assuming the class is the first segment in the URI
$currentMethod = $CI->uri->segment(2);

?>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskedinput.min.js" type="text/javascript"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskedinput.min.js" type="text/javascript"></script>



<script type="text/javascript">

/* $(document).ready(function(){
alert($("#jobamount").length);

}); */

var save_payment = 1;

function updateDefaultCategory(trec){
   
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
   if(MAINPAGENAME=='finance'){
   
   
 var opt_text = $(trec).find(':selected').data("tbl");
console.dir(opt_text);
	//$(".paymentcategory_dropdown").prop('selectedIndex', 0);
	//$('#select option:contains(ABC)').selected;
	if(opt_text=='Client'){
	var selectedText="Contract Labor(COGS)";
	}else if(opt_text=='Person'){
	var selectedText="SubContractor Comm";
	}else if(opt_text=='Vendor'){
	var selectedText="Materials and Supplies";
	}else if(opt_text=='Misc'){
	var selectedText="Miscellaneous Expenses";
	}else if(opt_text=='Sales_Rep'){
	var selectedText="Sales Rep Comm";
	}else if(opt_text=='Manager'){
	var selectedText="Manager Comm";
	}else{
	var selectedText="";
	}
	
	//alert(selectedText);
	if(selectedText!=''){
	$('.paymentcategory_dropdown option').map(function () {
       if ($(this).text() == selectedText) return this;
      }).attr('selected', 'selected');
	} 
	
	}
}


$(document).ready(function(e){
	
	/*code added by shakti*/

	$(".open-AddDialogAccount").click(function(){
		$("#account_data_form").removeAttr("style");
		$('.show_right_panel div.container').remove();
		$(".right_panel").removeClass("show_right_panel");
		$("body").removeClass("push");
		hideSlideAll();
		$('#loading-jobcapper-slide').show();
	});
	/*code end*/

	if($(".phone_number").length){
		$(".phone_number").mask("(999)-999-9999");
	}
	if($(".perMask").length){
		$(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});
	}
	if($(".curMask").length){
	   $(".curMask").maskMoney({thousands:',', decimal:'.', allowZero:true, prefix: ' $'});       
	}
   
 //btn update note
		$("#btnSubmitNote").click(function (e){
			var JobNoteVal = $("#JobNote").val()
			var job_note_id_update =   $("#JobNoteID").val();
			if(JobNoteVal == '' || job_note_id_update==''  ){
				$('#error_msg_note_edit').text('Please enter note');
                return false;
            }
			
			//ajax section
			$.ajax({
				type: "POST",
				url:  "<?php echo site_url('jobs/updatenote');?>",
				data: {JobNoteVal : JobNoteVal,job_note_id:job_note_id_update},
				dataType: "json",
				success: function(resp){
					$("#Note_"+job_note_id_update).html(JobNoteVal + '<input type="hidden" id="NoteValue_'+job_note_id_update+'" name="NoteValue_'+job_note_id_update+'" value="'+JobNoteVal+'">');
				}
			});
			hideRightSlide();
			hideSlideAll();
       });
	   
	   // //upload form add document
	   // $("#uploadForm").on('submit',(function(e) {
		// 	e.preventDefault();
		// 	var nme= document.getElementById("jobViewDocFile");
			
		// 	if(nme.value.length<4){
		// 		$('#error_msg_document_add').text('Please select document!');
		// 		return false;
		// 	}
		// 	var jobDocument = $("#jobViewDocFile").val();
		// 	var extension = jobDocument.split('.').pop().toUpperCase();
		// 	if (extension!="DOC" && extension!="XLS" && extension!="CSV" && extension!="DOCX" && extension!="PDF" && extension!="XLSX" && extension!="PNG" && extension!="JPG" && extension!="GIF" && extension!="JPEG"){
		// 		$('#error_msg_document_add').text('Invalid File Type!');
		// 		return false;
		// 	}
			
		// 	//ajax
		// 	$.ajax({
		// 		url: "<?php echo site_url('jobs/upload_document');?>",
		// 		type: "POST",
		// 		data:  new FormData(this),
		// 		contentType: false,
		// 		cache: false,
		// 		processData:false,
		// 		success: function(data)
		// 		{
		// 		  $('#DocumentTable tbody #Document_TR_No_Documents').remove();
		// 		  $('#DocumentTable').append(data);  
		// 		  hideRightSlide();
		// 		  hideSlideAll();
		// 	   }     
		//    });
		// }));
		
		// if(!(typeof $.urlParam === 'function')) {
		// //get url param
		// $.urlParam = function(name,url){
	
		// 	var results = new RegExp('[\?&]' + name + '=([^&#]*)').exec(url);
			
		// 	return results[1] || 0;
		// }
		// }
		// //get ucfirst
		// $.ucfirst=function(str,force){
      //     str=force ? str.toLowerCase() : str;
      //     return str.replace(/(\b)([a-zA-Z])/,
      //              function(firstLetter){
      //                 return   firstLetter.toUpperCase();
      //              });
		// }
		
		// });


var maintr = '';

function getJobs(tsd,payid,section){

var job_status = '';
if($('#job_status_modal').length){
var job_status = $('#job_status_modal').find('option:selected').val();
}

var client_id = '';
if($('#client_id').length){
var client_id = $('#client_id').val();
}


maintr = tsd;
    $.ajax({   
      type: "POST",
      url:  "<?php echo site_url('dashboard/getBrowseJobs');?>",   
      data: {'search_job_status': job_status,'search_client_id': client_id, 'payid': payid , section : section},  
      success: function(resp){
	
        $('#myModal_Browse_Jobs').html(resp).modal();
		// $('.modal-dialog').css();   
		
		/* $('#job_status_modal').change(function(){
			getJobs('new');
		}); */
		
		$('#Search_popup').click(function(){
			getJobs('new','');
		});
		
		
		$('.job_client_popup').autocomplete({

		source: function( request, response ) {

  		$.ajax({

  			url : '<?php echo site_url('jobs/auto_complete_client');?>',

  			dataType: "json",

  			method: 'post',

			data: {

			   job_client: request.term,

			},

			 success: function( data ) {

				 response( $.map( data, function( item ) {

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
			$('.job_client_popup').val(ui.item.data.Name);	
			$('.client_id').val(ui.item.data.ClientID);		
		},

		/* create: function () {
				$('.job_client_popup').autocomplete(".client_id", '');
		}, */

		change: function (event, ui) {
			if (ui.item === null) { 
			  $('.client_id').val('');
			 }
		   } 
	});
		
		$(".job_client_popup").on("keyup change", function() {
				var client_name = this.value;
					
			if(client_name.length < 1){
				$('.client_id').val('');
			}
		}); 
      }   
    });   
}  



function addjobrow(){

var tblrow = '<tr>\
				<td class="firstcolwidth"> <a href="javascript:void(0)" id="open_modal_popup" class="open_modal_popup colorblack" onclick="getJobs(this,\"\")"  tabindex="-1">Browse</a> <a href="javascript:void(0)" class="open_modal_popup colorblack" onclick="removethisrow(this)"  tabindex="-1" >Remove</a> </td>\
				<td> </td>\
				<td> \
				</td>\
				<td>\
				</td>\
				<td></div></td>\
				</tr>';
	
	$('.cstm_tbl2 tr:last').after(tblrow);
	
}

       

function addjob_inslider(jid, jname, clientname, payid){
$(".curMask").maskMoney({thousands:',', decimal:'.', allowZero:true, prefix: ' $'});
var tblrow = '<div class="text-center payment_slide_row">\
	<div class="col-md-33 col-xs-33"> \
	<span class="title_job">Job:</span> <span class="title_job_id">'+jname+' </span>  <span class="nameClientPayment">'+clientname+'</span> \
	</div>\
	<div class="col-md-33 col-xs-33 refundStatusShow"> \
	<input name="refund[]['+jid+']" id="refund_'+jid+'" value="1" type="checkbox"  tabindex="-1"> \
	</div>\
	<div class="col-md-33 col-xs-33 sectionPaymnetMode"> \
	<a href="javascript:void(0)" id="open_modal_popup" class="open_modal_popup colorblack table_ico fa fa-search green_ico" onclick="getJobs(this,null)" tabindex="-1"></a>  <a href="javascript:void(0)" class="open_modal_popup colorblack fa fa-close table_ico red_ico" onclick="removethisrow(this)"  tabindex="-1"></a><a href="<?php echo site_url('view-job/');?>/'+jid+'" tabindex="-1" ><img class="view_job_img" src="<?php echo site_url('');?>/themes/default/assets/images/30x30.jpg" width="30" height="30"></a>\
	</div>\
	<div class="col-md-100 col-xs-100 secondRowSection">  \
	<div class="slider_txtfield newSlideField"><label>CATEGORY:</label> <select  name="Account_id[]['+jid+']" class="form-control  select_dropdown paymentcategory_dropdown parsley-error" data-parsley-required="true">'+$('#slider_category_field_data').html()+'</select></div>\
	<div class="slider_txtfield amounttextfield" id="jobamount'+jid+'"> <input class=" amount_text form-control curMask jobamount'+jid+' totalamount " name="amount[]['+jid+']" id="amount_'+jid+'" value="$0.00" type="text"  onclick="calulateamount('+jid+')" onblur="calulateamount('+jid+')" onkeyup="calulateamount('+jid+')" ><input name="addamount[]['+jid+']" value="'+payid+'" type="hidden"></div>\
	</div>\
</div>';
		
	console.log($('.payment_slider_form_div div:last-child').html());
	
	if(maintr=='new'){
	$('.cstm_tbl2').find("div.payment_slide_row:last-child").after(tblrow);
	}else if(maintr.lenght>0){
	$(maintr).parent().parent().after(tblrow);
	$(maintr).parent().parent().remove();
	}
	if($(".curMask").length){
	$(".curMask").maskMoney({thousands:',', decimal:'.', allowZero:true, prefix: ' $'});
	}
	
}

function IsNumeric(control)
        {
            // regular expression
            //var rgexp = new RegExp("^\d*([.]\d{2})?$");
            var rgexp = new RegExp("^[0-9]*\.[0-9]{2}$");
            var input = control;

            if (input.match(rgexp) || $.isNumeric( control )){
			// alert("ok");
				return true;
				
				console.log('ok');
			}  
            else{
               // alert("no");
			   
			   return false;
			   console.log('no');
			  
			}
        }


		
function updateJobHours(table, id, v, field){
	
	//data-parsley-pattern="^[0-9]*\.[0-9]{2}$"
	//console.log($( "#jobhour"+id ).length);
	console.log($(field).val());
	
	if(IsNumeric(v) || v==''){
	//$( "#jobhour"+id ).removeClass( "error_validation" );
	$( field ).removeClass( "error_validation" );
	
	$.ajax({
		type: "POST",
		url:  "<?php echo base_url()?>jobs/updateJobHours",
		datatype:'text/html',
		data:{'table':table, 'id':id, 'val':v},
		success:function(response){
			
		}
	});
	}else{
	
	$( field ).addClass( "error_validation" );
	}
}


function addjob_invoiceslider(jid, jname,payid, maintr){
$(".curMask").maskMoney({thousands:',', decimal:'.', allowZero:true, prefix: ' $'});
var tblrow = '<tr>\
				<td class="firstcolwidth"> <a class="table_ico fa fa-search green_ico" href="<?php echo site_url('view-job/');?>/'+jid+'" tabindex="-1" ></a> <a href="javascript:void(0)" class="open_modal_popup colorblack" onclick="removethisrow(this)"  tabindex="-1">Remove</a>  </td>\
				<td>'+jname+' </td>\
				<td class="payment_category_column">  <div class="slider_txt"><input type="text" name="code[]" id="code'+jid+'"></div></td>\
			  <td >	<div class="slider_txt"><input type="text" name="description[]" id="description"></div> </td>\
				<td><div class="slider_txt"><input class="form-control quantity" type="text" name="qty[]" id="qty'+jid+'" onclick="calulateInvoiceAmount(this)" onblur="calulateInvoiceAmount(this)" onkeyup="calulateInvoiceAmount(this)" data-parsley-required="true" ></div></td>\
				<td><div class="slider_txt"><input class="curMask per_amount amount_text form-control" type="text" name="per[]" id="per'+jid+'" value="$0.00" data-parsley-required="true" ></div></td>\
				<td><div class="slider_txt"><input class="curMask totalamountinvoice amount_text form-control" type="text" name="amount[]['+jid+']" id="amount'+jid+'" onclick="calulateInvoiceAmount(this)" onblur="calulateInvoiceAmount(this)" onkeyup="calulateInvoiceAmount(this)"  value="$0.00" data-parsley-required="true" ></div></td>\
				</tr>';
				
				//alert($('.cstm_tbl2 tr:last').length);
	if(maintr=='new'){
	$('.cstm_tbl2 tr:last').after(tblrow);
	}else{
	$(maintr).parent().parent().after(tblrow);
	$(maintr).parent().parent().remove();
	}
	if($(".curMask").length){
	$(".curMask").maskMoney({thousands:',', decimal:'.', allowZero:true, prefix: ' $'});
	}
	
	
}




function removethisrow(trs){

if($(".cstm_tbl2 .payment_slide_row").length<3){
alert("Can not delete last record of table");
return true;
}


$(trs).closest(".payment_slide_row").remove();
calulateamount('null');
}


	var EXPENSEAUTOCOMPLETE=[];
	var LOGGEDUSERID='';
	
	//get lastPart of url
	$.lastPartUrl=function(currentUrl){
		return currentUrl.substr(currentUrl.lastIndexOf('/') + 1);
	}
		
	var JOBID=$.lastPartUrl('<?php echo current_url()?>');
	
	function getPaymentsAjax(id,type){
		$.ajax({
			type: "POST",
			url:  "<?php echo base_url()?>jobs/getPayments/"+id+"/"+type,
			datatype:'text/html',
			success:function(payments){
				if(payments!=''){
					var html=$.parseHTML(payments);
					var totalAmount=$(html).find('.jobViewPaymentTotalAmount').val();
					$('#'+type+'PaymentBody').html(payments);
					$('#'+type+'PaymentBody').parents('table').prev('.modified_head').find('.view-job-payment-list-span').text(totalAmount);
				}
			}
		});
	}
		
	//getClientPayments(getting all client payments)
	function getClientPayments(id,type){
		getPaymentsAjax(id,type);
	}
		
	//getMaterialPayments(getting all material payments)
	function getMaterialPayments(id,type){
		getPaymentsAjax(id,type);
	}
		
	//getLaborPayments(getting all labor payments)
	function getLaborPayments(id,type){
		getPaymentsAjax(id,type);
	}
		
	//getMiscPayments(getting all misc payments)
	function getMiscPayments(id,type){
		getPaymentsAjax(id,type);
	}
		
	//getMiscPayments(getting all misc payments)
	function getSalesPayments(id,type){
		getPaymentsAjax(id,type);
	}
		
	//getManagerPayments(getting all manager payments)
	function getManagerPayments(id,type){
		getPaymentsAjax(id,type);
	}
	
	//edit job note click icon
	function edit_job_note(id){
		
		$('#noteSectionSlideAdd').hide();
		
		var noteV = $("#NoteValue_"+id).val();
		showRightSlide();
		$('.show_right_panel h1.panel_title').text('Edit Note');
		$('#noteSectionSlideEdit').show();
		$('#loading-jobcapper-slide').fadeOut(1000);
		$("#JobNote").val(noteV);
		$("#JobNoteID").val(id);
	}
	
	//common showRightSlide
	function showRightSlide(){
		LOGGEDUSERID='<?php echo $this->session->userdata('user_id')?>';
		if(LOGGEDUSERID=='' || LOGGEDUSERID==null){
			window.location.href="<?php echo base_url()?>login";
			return false;
		}
		$(".right_panel").addClass("show_right_panel");
		$("body").addClass("push");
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
	
	//delete job note icon
	function delete_job_note(note_id){
		if (confirm("Are you sure you want to delete this note?")) {
			var job_note_id =   note_id;
			$.ajax({
				type: "POST",url:  "<?php echo site_url('jobs/deletenote');?>",
				data: {job_note_id : note_id},
				dataType: "json",
				success: function(resp){ 
					var count = $('#NoteTable tbody').children().length;
                    if(count == 1){
                       $('#NoteTable').append('<tr id="Note_TR_No_Notes"><td colspan="3"> No Notes Found</td></tr>');
                    }
					$("#Note_TR_"+note_id).remove();						}
			});
		}
		return false;
	}
	
	//add document click
	function new_document(id){
		showRightSlide();
		$('.show_right_panel div.container').remove();
		$('.show_right_panel h1.panel_title').text('Add Document');
		$('.docSectionSlideAdd').show();
		$('#loading-jobcapper-slide').fadeOut(1000);
	}
	
	//add document click
	function new_note(id){
		$('#noteSectionSlideEdit').hide();
		showRightSlide();
		$('.show_right_panel h1.panel_title').text('Add Note');
		$('.show_right_panel div.container').remove();
		$('#noteSectionSlideAdd').show();
		$('#loading-jobcapper-slide').fadeOut(1000);
	}
	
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
	
	var APPENDPAYMENTELEMENT='';
	var IsSubscriptionOver = '<?php echo $IsSubscriptionOver?>';
	
	function changechecknum(){
		
		//$('#parentid option[value=""]').attr('selected','selected');
		$("#parentid").prop("selectedIndex", 0);
	}
	
	function setchecknum(the){
		
		$('.slider_txtfield #check').val($("#parentid :selected").data("check"));
	
	}
	
	
	function selectPayCategory(appendId){
	
		var selectedText="";
		var recitype = '';
		if(appendId=='materialpayment'){
		recitype = 'Vendor';
		var selectedText="Materials(COGS)";
		}
		if(appendId=='laborpayment'){
		recitype = 'Person';
		var selectedText="SubContractor Comm(COGS)";
		}
		if(appendId=='miscellaneousPayment'){
		recitype = 'misc_';
		var selectedText="Miscellaneous(COGS)";
		}
		if(appendId=='salespayment'){
		
		var selectedText="Sales Rep Comm(COGS)";
		}
		if(appendId=='managerpayment'){
		
		var selectedText="Manager Comm(COGS)";
		}
		
		if(selectedText!=''){
		$('.paymentcategory_dropdown option').map(function () {
		   if ($(this).text() == selectedText) return this;
		  }).attr('selected', 'selected');
		}
		
		return recitype;
	
	}
	
	
	//add client payment method
	/*edited on 2-1-2018*/
	function addClientPayment(urls,title,appendId){
	
		save_payment = 1;
		
		if(IsSubscriptionOver == 'yes') {
			$('#subscriptionOverMessage').modal('show');       
			return false;
		}
		var paymentsubmittype = '';
		if(appendId=='paybalance'){
		paymentsubmittype = 'paybalance';
		appendId = 'miscellaneousPayment';
		}
		
		<?php
		if(isset($_GET["AccountID"]) && $_GET["AccountID"]!=''){
		?>
		urls=urls+'&AccountID=<?php echo $_GET["AccountID"];?>';
		<?php
		}
		?>
		
		if(paymentsubmittype !=''){
		urls=urls+'&paymentsubmittype='+paymentsubmittype+'&entityid=<?php echo $_GET["entityid"];?>&entity=<?php echo $_GET["entity"];?>';
		}
		
		showRightSlide();
		$('.show_right_panel h1.panel_title').text(title);
				
		APPENDPAYMENTELEMENT=appendId;
		
		
		
		$.ajax({
			url:urls ,
			type: "get",
			async: false,
			success: function(data){		
				if(data==''){
					window.location.href="<?php echo base_url()?>login";
					return false;
				}
				
					
				$('#loading-jobcapper-slide').fadeOut(1000);
				var result=$.parseHTML(data);
				var html=$(result).find('#add_venderpage').html();
				$('.show_right_panel div.container').remove();
				if($('.empty_row_payment').length>0){
					$('.empty_row_payment').remove();
				}
				$('.panel_title').after(html);
				$(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").focus(function() {
					$(this).closest('.slider_content_row').addClass("focused");
				});
				$(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").blur(function() {
					$(this).closest('.slider_content_row').removeClass("focused");
				});
				
				
				$(".accordion").accordion({
					collapsible: true, 
					autoHeight: false, 
					animated: 'swing',
					changestart: function(event, ui) {
						child.accordion("activate", false); 
					},
					activate: function(event, ui) {
						var scrollTop = $(".accordion").scrollTop();
						if(!ui.newHeader.length) return;
						var top = $(ui.newHeader).offset().top;
						$("html,body").animate({
							scrollTop: scrollTop + top - 35
						}, "fast");
		
					}
				});
				
				$('.mobile_only_table .table_head_parent .table_row .table_head').each(function(){
					var currentThIndex=$(this).index();
					var currentThText=$(this).text();
					var elemnt=parseInt(currentThIndex)+1;
					$(".mobile_only_table .table_data_parent .table_row .table_data:nth-child("+elemnt+")").append("<span class='responsive_headings'>"+currentThText+"</span>");
				});
				
				if(appendId=='jobViewClientPayment'){				 
					if($("#payment_type").val() == '<?php echo PAYMENT_TYPE_CHECK;?>'){
						$("#Account_auto_id").val(<?php echo $UndepositedID;?>);
					}				 
				 }
				 
				 //$(".datepicker_field").click(function(){ $('.datepicker_field_input').datepicker().datepicker( "show" );});
				 //$(".cc").click(function(){ $('.cc').datepicker().datepicker( "show" );});
				//$(".datepicker_field:last").click(function(){ $('.datepicker_field_input:last').datepicker().datepicker( "show" );});
				
				$("#payment_date_add").datepicker({changeYear: true,   
    });
				$( "#payment_date_add" ).datepicker( "option", "dateFormat", "m/d/y" );
				$("#payment_date_edit").datepicker({changeYear: true,   
    });
			    $( "#payment_date_edit" ).datepicker( "option", "dateFormat", "m/d/y" );
			    $("#payment_date_add").datepicker('setDate', new Date());
				
				getEmpType($.urlParam('param',urls));//get vendor,subbcontractor and manager dropdown
				
				recitype = selectPayCategory(appendId);
	
				/*Code commented by Shakti 3-1-2018
				* it was not displaying the options in the Add Income slider on Finance page
				*/		
				
				//$("#recipient").find("option.misc_data").hide();
				
				$("#recipient").find("option."+recitype+"data").show();
				
				
				$("#splitcheck").click(function(){
				
					if ($(this).is(':checked')) {
						$("#splitcheckoption").show();
					}else{
						$("#splitcheckoption").hide();
					}

				});
				
				var mainjobid= $("#main_job_id").val();
				
				$("#jobamount").html(sumjq('.jobamount'+mainjobid));
				$("#totalamount").html(sumjq('.totalamount'));
				
				
				$('#jobCapperJoballchecknum').click( function() { 
					$("#myModal_allchecknum_Option").modal('show');
					
				}); 
				
				$('.tbl-accordion-nested').each(function(){
				
				  var thead = $(this).find('thead');
				  var tbody = $(this).find('tbody');
				  
				  tbody.hide();
				  thead.click(function(){
					tbody. slideToggle();
				  })
				});
				
				//datepicker
				// $('.datepicker_field_input').datepicker({
					// changeYear: true,
					
				// });
				//datepicker_field
				
				$('.viewJobTopHeader').find('.heading-type-main').remove();
				$('.mrgnnHeadtitle').remove();
				$('form#addpayment a#row_modal_1').attr('data-target','myModal_1_sales');
				$('form#addpayment a#jobCapperJoballchecknum').attr('data-target','myModal_allchecknum_Option');
				$('#Account_auto_id').parents('.slider_content_row').prev().show();
				$('#Account_auto_id').parents('.slider_content_row').prev().prev().show();
				
				
				$("input[name='expense_account_id']").val('Contract Labor');
				$('#Account_id').val('<?php echo PAYMENT_CATEGORY_DEFAULT_SUBCONTROCTOR_PAYMENT_ID;?>');
				if($(".perMask").length){
				$(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});
				}
				if($(".curMask").length){
				$(".curMask").maskMoney({thousands:',', decimal:'.', allowZero:true, prefix: ' $'});
				}
				if($(".phone_number").length){
				$(".phone_number").mask("(999)-999-9999");
				}
				
				$("#statustxt").val('');
			
				//alert('testtest');
				console.log('change_payment_type 390');
				//payment type section
				
				change_payment_type('1','add');
				
				
				//$('#amount').focus(); 
				$('#recipient').focus(); 
					$('#sales_person').autocomplete({
						source: function( request, response ) {
							$.ajax({
								url : '<?php echo site_url('jobpayment/sales_person_autocomplete');?>',
								dataType: "json",
								method: 'post',
								data: {
									sales_person_name: request.term,
								},
								success: function( data ) {
									response( $.map( data, function( item ) {
										return {
											label: item.PersonName  ,
											value: item.PersonName ,
											data : item
										}
									}));
								}
							});
						},
						autoFocus: true, 
						minLength: 0,
						select: function( event, ui ) {	
							$('#recipient').val(ui.item.data.PersonID);		
						}	
					});
			}     
		});
	}
	
	var HIDDENPAYMENTID='';
	var GLOBALTHIS='';
		
	function calulateamount(mainjobid){
	
	//console.log('sdasdd');
	var mainjobid= $("#main_job_id").val();
	
	//alert($("#jobamount").length);
	console.log(sumjq('.jobamount'+mainjobid));
	console.log($("#jobamount").length);
	
	$("#jobamount").html(sumjq('.jobamount'+mainjobid));
	$("#totalamount").html(sumjq('.totalamount'));
		
	}
	

	function calulateInvoiceAmount(th, type){
	
	//console.log('Qty: ' + jQuery(th).val() );
	console.log('Per: ' + jQuery(th).closest('tr').find('.amount_text').val() );
	//return;
	
	if(type=='amount'){
	
	
	}else if(type=='amount'){
	
	
	}
	
	jQuery(th).closest('tr').find('.amount_text').val();
	
	
	
	
	var invoicetotalamount = sumjq('.totalamountinvoice');
	
	$("#jobamount").html(invoicetotalamount);
	$("#totalamount").html(invoicetotalamount);
	
	var taxval =  Number($("#tax").val().replace('$',''));
	var discountval =  Number($("#discount").val().replace('$',''));
	var previous_paidval =  Number($("#previous_paid").val().replace('$',''));
	
	var invoicetotalamount =  Number(invoicetotalamount.replace('$',''));
	//alert(taxval);
	/* console.log(taxval);
	console.log((taxval + discountval + previous_paidval ));
	console.log(invoicetotalamount); */
	
	var due_amount_div_amt = (invoicetotalamount-taxval-discountval-previous_paidval);
	
	//console.log(due_amount_div_amt);
	
	$(".due_amount_div").html( curformat(due_amount_div_amt) );
	
	
	}
	
	
	
	function curformat(total ) {
		  var neg = false;
		if(total < 0) {
			neg = true;
			total = Math.abs(total);
		}
		return (neg ? "-$" : '$') + parseFloat(total, 10).toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, "$1,").toString();
   
	}
	
	//
	sumjq = function(selector) {
			var sum = 0;
			
			$(selector).each(function() {
				sum += Number($(this).val().replace('$',''));
				
			});
			return curformat(sum);
		}
	
	//edit payment method recipient
	function editClientPayment(urls,title,appendId,hiddenpaymentId,th){
		save_payment = 1;
		if(IsSubscriptionOver == 'yes') {
			$('#subscriptionOverMessage').modal('show');       
			return false;
		}
		
		
		$('#myModal_allchecknum_Option').modal('hide');
		
		showRightSlide();
		$('.show_right_panel h1.panel_title').text("Edit "+title+" Expense");
		
		
		APPENDPAYMENTELEMENT=appendId;
		HIDDENPAYMENTID=hiddenpaymentId;
		GLOBALTHIS=$(th);
		
				
		$.ajax({
			url:urls ,
			type: "get",
			success: function(data){
			
				if(data==''){
					window.location.href="<?php echo base_url()?>login";
					return false;
				}
				
				var result=$.parseHTML(data);
				var html=$(result).find('#add_venderpage').html();
				$('.show_right_panel div.container').remove();
				if($('.empty_row_payment').length>0){
					$('.empty_row_payment').remove();
				}
				
				$('.panel_title').after(html);
				if(APPENDPAYMENTELEMENT!='salespayment'){
					//alert($.urlParam('entityid',urls));
					//alert($.urlParam('param',urls));
					results = new RegExp('[\?&]param=([^&#]*)').exec(urls);
			
					$paramsid = results[1] || 0;
					getEmpType($paramsid,HIDDENPAYMENTID);//get vendor,subbcontractor and manager dropdown
				}
				$('#jobCapperJoballchecknum').click( function() { 
					$("#myModal_allchecknum_Option").modal('show');
				}); 
				
				/* $( "#accordion" ).accordion({
				  heightStyle: "fill"
				}); */
				
				$('.tbl-accordion-nested').each(function(){
				
				  var thead = $(this).find('thead');
				  var tbody = $(this).find('tbody');
				  
				  tbody.hide();
				  thead.click(function(){
					tbody. slideToggle();
				  })
				});


				var receiptType=$.urlParam('param',urls);
				//$('input[name="recipient_type"]').val(receiptType);
				//datepicker
				$("#payment_date_add").datepicker({changeYear: true,   
    });
				$( "#payment_date_add" ).datepicker( "option", "dateFormat", "m/d/y" );
				$("#payment_date_edit").datepicker({changeYear: true,   
    });
			    $( "#payment_date_edit" ).datepicker( "option", "dateFormat", "m/d/y" );
				if($( "#payment_date_edit" ).val()==''){
			    $("#payment_date_add").datepicker('setDate', new Date());
				}
				 //$('#amount').focus(); 
				 $('#recipient').focus(); 
				 
				 $(".datepicker_field").click(function(){ $('.datepicker_field_input').datepicker().datepicker( "show" );});
				 
				 
				 
				 if ($("#splitcheck").is(':checked')) {
				 $("#splitcheckoption").show();
				 $("#splitcheckoption1").show();
				 }
				 
				 
				 $("#splitcheck").click(function(){
				
					if ($(this).is(':checked')) {
						$("#splitcheckoption").show();
						$("#splitcheckoption1").show();
					}else{
						$("#splitcheckoption").hide();
						$("#splitcheckoption1").hide();
					}

				});
				
				
				
				var mainjobid= $("#main_job_id").val();
				
				$("#jobamount").html(sumjq('.jobamount'+mainjobid));
				$("#totalamount").html(sumjq('.totalamount'));
			
				//set dropdown selected
				setTimeout(function(){
					if($("#checknum_"+appendId+"_"+hiddenpaymentId).val()=='1'){
						$('#payment_type').val(1);
					}
					if(APPENDPAYMENTELEMENT!='jobViewClientPayment'){
						$("input[name='expense_account_id']").val($("#account_"+appendId+"_"+hiddenpaymentId).val());
					}
					if(APPENDPAYMENTELEMENT=='salespayment'){
						$("#sales_person").val($("#paidto_"+appendId+"_"+hiddenpaymentId).val());
					}else if(APPENDPAYMENTELEMENT=='miscellaneousPayment'){
						
						//$("#recipient").val($("#paidto_"+appendId+"_"+hiddenpaymentId).val());
						///alert($("#paidto_"+appendId+"_"+hiddenpaymentId).val());
					}else{
						$("#recipient option:contains(" + $.ucfirst($("#paidto_"+appendId+"_"+hiddenpaymentId).val() + ")")).attr('selected', 'selected');
					}
					if(APPENDPAYMENTELEMENT=='jobViewClientPayment'){
						$('#Account_auto_id').parents('.slider_content_row').prev().show();
						$('#Account_auto_id').parents('.slider_content_row').prev().prev().show();
						if($("#checknum_"+appendId+"_"+hiddenpaymentId).val()!=1){
							$('form#editpayment div#payment_check_option').hide();
							$('form#editpayment div#payment_check_option').removeAttr('data-parsley-required');
							$('form#editpayment input#check').attr('data-parsley-required', 'false');
						}
					}else{
						//$('#Account_auto_id').parents('.slider_content_row').prev().show();
						//$('#Account_auto_id').parents('.slider_content_row').prev().prev().show();
						change_payment_type($("#checknum_"+appendId+"_"+hiddenpaymentId).val(),'edit');
					}
					  change_payment_type($('form#addpayment select#payment_type').val(),'edit');
					 // $('form#editpayment select#payment_type').val($("#checknum_"+appendId+"_"+hiddenpaymentId).val());
					  //$("#Account_auto_id").val($("#account_type_"+appendId+"_"+hiddenpaymentId).val());
					  
				},500);
				setTimeout(function(){
					if(APPENDPAYMENTELEMENT=='salespayment'){
						$("#sales_person").val($("#paidto_"+appendId+"_"+hiddenpaymentId).val());
					}else if(APPENDPAYMENTELEMENT=='miscellaneousPayment'){
						//$("#recipient").val($("#paidto_"+appendId+"_"+hiddenpaymentId).val());
					}else{
						$("#recipient option:contains(" + $.ucfirst($("#paidto_"+appendId+"_"+hiddenpaymentId).val() + ")")).attr('selected', 'selected');
					}
				},500);
				$('.viewJobTopHeader').find('.heading-type-main').remove();
				$('.mrgnnHeadtitle').remove();
				if($(".perMask").length){ 
			    $(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});
				}
				if($(".curMask").length){
				$(".curMask").maskMoney({thousands:',', decimal:'.', allowZero:true, prefix: ' $'});
				}
				if($(".phone_number").length){
				$(".phone_number").mask("(999)-999-9999");        
				}
				setTimeout(function(){
					var divWidth = $('input.form-control.expense_account.ui-autocomplete-input').width();
					$('.ui-autocomplete').css('min-width', (parseFloat(divWidth)+24)+'px');
				},500);
				$(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").focus(function() {
						$(this).closest('.slider_content_row').addClass("focused");
				});
				$(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").blur(function() {
					$(this).closest('.slider_content_row').removeClass("focused");
				});
				$(".accordion").accordion({
					collapsible: true, 
					autoHeight: false, 
					animated: 'swing',
					changestart: function(event, ui) {
						child.accordion("activate", false); 
					},
					activate: function(event, ui) {
						var scrollTop = $(".accordion").scrollTop();
						if(!ui.newHeader.length) return;
							var top = $(ui.newHeader).offset().top;
							$("html,body").animate({
								scrollTop: scrollTop + top - 35
							}, "fast");
					}
				});
				$('.mobile_only_table .table_head_parent .table_row .table_head').each(function(){
					var currentThIndex=$(this).index();
					var currentThText=$(this).text();
					var elemnt=parseInt(currentThIndex)+1;
					$(".mobile_only_table .table_data_parent .table_row .table_data:nth-child("+elemnt+")").append("<span class='responsive_headings'>"+currentThText+"</span>");
				});
				
				$('#sales_person').autocomplete({
						source: function( request, response ) {
							$.ajax({
								url : '<?php echo site_url('jobpayment/sales_person_autocomplete');?>',
								dataType: "json",
								method: 'post',
								data: {
									sales_person_name: request.term,
								},
								success: function( data ) {
									response( $.map( data, function( item ) {
										return {
											label: item.PersonName  ,
											value: item.PersonName ,
											data : item
										}
									}));
								}
							});
						},
						autoFocus: true, 
						minLength: 0,
						select: function( event, ui ) {	
							$('#recipient').val(ui.item.data.PersonID);		
						}	
					});
					setTimeout(function(){
						$('#loading-jobcapper-slide').fadeOut(1000);
					},800);
			}
		   
		});
	}
	
	
	
	//edit payment method recipient
	function editInvoice(urls,title,appendId,hiddenpaymentId,th,jobbaseentityid){
		save_invoice = 1;
		if(IsSubscriptionOver == 'yes') {
			$('#subscriptionOverMessage').modal('show');       
			return false;
		}
		
		
		$('#myModal_allchecknum_Option').modal('hide');
		
		showRightSlide();
		$('.show_right_panel h1.panel_title').text("Edit "+title+" Expense");
		
		
		APPENDPAYMENTELEMENT=appendId;
		HIDDENPAYMENTID=hiddenpaymentId;
		GLOBALTHIS=$(th);
		
				
		$.ajax({
			url:urls ,
			type: "get",
			data:{'jobbaseentityid':jobbaseentityid},
			success: function(data){
			
			
				if(data==''){
					window.location.href="<?php echo base_url()?>login";
					return false;
				}
				
				$('#loading-jobcapper-slide').fadeOut(1000);
				
				var result=$.parseHTML(data);
				var html=$(result).find('#add_venderpage').html();
				$('.show_right_panel div.container').remove();
				if($('.empty_row_payment').length>0){
					$('.empty_row_payment').remove();
				}
				
				$('.panel_title').after(html);
								
				if($(".perMask").length){
				$(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});
				}
				if($(".curMask").length){
				$(".curMask").maskMoney({thousands:',', decimal:'.', allowZero:true, prefix: ' $'});
				}
				$('.tbl-accordion-nested').each(function(){
				
				  var thead = $(this).find('thead');
				  var tbody = $(this).find('tbody');
				  
				  tbody.hide();
				  thead.click(function(){
					tbody. slideToggle();
				  })
				});

				
				
				var receiptType=$.urlParam('param',urls);
				//$('input[name="recipient_type"]').val(receiptType);
				//datepicker
				$("#payment_date_add").datepicker();
				$( "#payment_date_add" ).datepicker( "option", "dateFormat", "m/d/y" );
				$("#payment_date_edit").datepicker();
			    $( "#payment_date_edit" ).datepicker( "option", "dateFormat", "m/d/y" );
				if($( "#payment_date_edit" ).val()==''){
			    $("#payment_date_add").datepicker('setDate', new Date());
				}
				 //$('#amount').focus(); 
				 $('#recipient').focus(); 
				 
				 $(".datepicker_field").click(function(){ $('.datepicker_field_input').datepicker().datepicker( "show" );});
				 
				 
				 
				 if ($("#splitcheck").is(':checked')) {
				 $("#splitcheckoption").show();
				 $("#splitcheckoption1").show();
				 }
				 
				 
				 $("#splitcheck").click(function(){
				
					if ($(this).is(':checked')) {
						$("#splitcheckoption").show();
						$("#splitcheckoption1").show();
					}else{
						$("#splitcheckoption").hide();
						$("#splitcheckoption1").hide();
					}

				});
				
				
				
				var mainjobid= $("#main_job_id").val();
				
				$("#jobamount").html(sumjq('.jobamount'+mainjobid));
				$("#totalamount").html(sumjq('.totalamount'));
			
				//set dropdown selected
			
				$(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").focus(function() {
						$(this).closest('.slider_content_row').addClass("focused");
				});
				
				$(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").blur(function() {
					$(this).closest('.slider_content_row').removeClass("focused");
				});
				
				$('.mobile_only_table .table_head_parent .table_row .table_head').each(function(){
					var currentThIndex=$(this).index();
					var currentThText=$(this).text();
					var elemnt=parseInt(currentThIndex)+1;
					$(".mobile_only_table .table_data_parent .table_row .table_data:nth-child("+elemnt+")").append("<span class='responsive_headings'>"+currentThText+"</span>");
				});
				
					setTimeout(function(){
						$('#loading-jobcapper-slide').fadeOut(1000);
					},800);
			}
		   
		});
	}
	
	function print_jb()
	{
		$("#PrintJobsShow").modal('show');
		
	}
	
	function print_jb_edit()
	{
		$("#PrintJobsShowEdit").modal('show');
		
	}
	
	function pdf_option_jobs_edit(val){
			if(val == 'viewjobprintedit'){
				

			var myUrl = '<?php echo site_url('viewprintjobs/');?>';	
			var role = '<?php echo ROLE_MISCELLANEOUS;?>';	
			
			var recipient = $("#editpayment #recipient option:selected").text();	
			var recipient_misc = $("#editpayment #recipient_misc option:selected").text();	
			var sales_person = $("#editpayment #sales_person").val();	
			var payment_date_add = $("#editpayment #payment_date_edit").val();	
			var amount = $("#editpayment #amount").val();
			var check = $("#editpayment #check").val();
			var note = $("#editpayment textarea#note").val();
			var paramvalue = $("#editpayment #paramvalue").val();
			if(paramvalue == role)
			{
				recipient = recipient_misc;
			}
			$.ajax({   
			type: "POST",   
			url:  myUrl,   
			data: {recipient : recipient,
			payment_date_add: payment_date_add,
			amount:amount,
			check:check,
			note:note,
			paramvalue:paramvalue,
			sales_person
			},  
			success: function(resp)
			{   
			window.open(resp, '_blank'); 
			}   
			});
			}

			if(val == 'email'){
			return false;
			}

	}
	
	function pdf_option_jobs(val){
			if(val == 'viewjobprint'){

			var myUrl = '<?php echo site_url('viewprintjobs/');?>';	

			var recipient = $("#addpayment #recipient option:selected").text();	
			var sales_person = $("#addpayment #sales_person").val();	
			var payment_date_add = $("#addpayment #payment_date_add").val();	
			var amount = $("#addpayment #amount").val();
			var check = $("#addpayment #check").val();
			var note = $("#addpayment textarea#note").val();
			var paramvalue = $("#addpayment #paramvalue").val();

			$.ajax({   
			type: "POST",   
			url:  myUrl,   
			data: {recipient : recipient,
			payment_date_add: payment_date_add,
			amount:amount,
			check:check,
			note:note,
			paramvalue:paramvalue,
			sales_person
			},  
			success: function(resp)
			{   
			window.open(resp, '_blank'); 
			}   
			});
			}

			if(val == 'email'){
			return false;
			}

	}
	
	
	function pdf_option_invoice(invoiceid){
		
		if(invoiceid=='print'){
		$('#addInvoice').attr('action','<?php echo site_url('jobs/printinvoice/');?>');
		$('#print_action').val('print_data');
		$('#addInvoice').submit();
		  
		  
		/* function(e) {
			e.preventDefault();
			this.target = 'formpopup';
			Shadowbox.open({
			  content:    '<?php echo site_url('jobs/printinvoice/');?>',
			  height:     300,
			  width:      500
			});
		  } */
		/* $('#addInvoice').attr('action','<?php echo site_url('jobs/printinvoice/');?>');
		$('#addInvoice').submit(function() {
			window.open('', 'formpopup', 'width=400,height=400,resizeable,scrollbars');
			this.target = 'formpopup';
		}); */
		
		return true;
		}
		
		var d = new Date();
		var myUrl = '<?php echo site_url('jobs/printinvoice/');?>/'+invoiceid;
		var name= "to_print";
		var specs = 'scrollbars=yes,width=1600,height=1600,_blank';
		var printWindow = window.open(myUrl, name+d.getTime(), specs); 
		var printAndClose = function () { 
			if (printWindow.document.readyState == 'complete') {   
					clearInterval(sched);
			}   
		}     
		var sched = setInterval(printAndClose, 500);        

	}
	
	//change payment type method
	function change_payment_type(payment_type_value,fnctype){
		
		/*return true; */
		//alert('lkdsghfdgjkh');
		//$("#PrintExpensesJobs").hide();
		$("#PrintExpensesJobsEdit").hide();
		$("#payment_check_option").hide();
		$("#splitcheck").hide();
		$("#splitcheck").attr("disabled","true");
		$("#splitcheck_div").hide();
		$('#check').attr('data-parsley-required', 'false');
		
		if(payment_type_value == '<?php echo PAYMENT_TYPE_CHECK;?>'){
			$("#PrintExpensesJobsEdit").show();			
			$('#check').attr('data-parsley-required', 'true');
			$("#payment_check_option").show();
			$("#splitcheck").show();
			$("#splitcheck").removeAttr("disabled");
			$("#splitcheck_div").show();
			$("#PrintExpensesJobs").show();
		}
		if(payment_type_value == '<?php echo PAYMENT_TYPE_CREDIT_CARD;?>'){		
			$("input[name='expense_account_id']").val('Accounts Payable');
			$('#Account_id').val('<?php echo PAYMENT_CATEGORY_ACCOUNT_PAYABLE_ID;?>');
		}else {
			$("input[name='expense_account_id']").val('');
			$('#Account_id').val('');
		}
		
		$("#Account_auto_id").show();
		$(".fromaccount_rec").show();
		if(payment_type_value == '<?php echo PAYMENT_CHARGE_AC;?>'){	
		$("#Account_auto_id").hide();
		$(".fromaccount_rec").hide();
		}
		
	
		// $("#Account_auto_id option").show();
		 //alert(jobViewClientPayment);
		if(APPENDPAYMENTELEMENT=='jobViewClientPayment'){ 
		AccountPaymentTypeSelectionClient(payment_type_value,fnctype); 
		}else{ 
		AccountPaymentTypeSelectionExpense(payment_type_value,fnctype);} 
		
	}
	
	
	
	/*account selection*/
	var selectedIndex=0;
	function AccountPaymentTypeSelectionClient(payment_type_value,fnctype){
		$('.jobcapperAccountJob').hide();
		$("#Account_auto_id option").each(function(){
			var currentText=$(this).text().toLowerCase();
			switch(payment_type_value){
				case '1':
				case '2':
				if(($(this).data('type')=='Asset') && ($(this).data('category')=='Bank')){
					$(this).show();
					if(selectedIndex==0){
						selectedIndex=$(this).val();
					}
				}
				if(currentText.indexOf('cash')>=0){
					$(this).show();
					if($(this).data('category')=='Undeposited Funds'){
						selectedIndex=$(this).val();
					}
				}
				
				if(currentText.indexOf('undeposited funds')>=0){
					$(this).show();
					if($(this).data('category')=='Undeposited Funds'){
						selectedIndex=$(this).val();
					}
				}
				
				break;
				case '3':
				case '6':
				case '4':
				
				if(($(this).data('type')=='Asset') && ($(this).data('category')=='Bank')){
					$(this).show();
					if(selectedIndex==0){
						selectedIndex=$(this).val();
					}
				}
				break;
				case '5':
				if(($(this).data('type')=='Asset') && ($(this).data('category')=='Bank')){
					$(this).show();
					if(selectedIndex==0){
						selectedIndex=$(this).val();
					}
				}
				/* edited on 3-02-2018 */
				if(currentText.indexOf('cash')>=0 || currentText.indexOf('undeposited funds')>=0){
					$(this).show();
					if($(this).data('category')=='Undeposited Funds'){
						selectedIndex=$(this).val();
					}
				}
				break;
			}
		});
		
		if(fnctype=='add' || typeof  fnctype==="undefined"){
		$("#Account_auto_id").val(selectedIndex);
		}
		
		
		selectedIndex=0;
	}
	
	var selectedIndexExpense=0;
	function AccountPaymentTypeSelectionExpense(payment_type_value,fnctype=''){
		$('.jobcapperAccountJob').hide();
		$("#Account_auto_id option").each(function(){
			var currentText=$(this).text().toLowerCase();
			switch(payment_type_value){
				case '1':
				case '6':
				if(($(this).data('type')=='Asset') && ($(this).data('category')=='Bank')){
					$(this).show();
					if(selectedIndexExpense==0){
						selectedIndexExpense=$(this).val();
					}
				}
				break;
				case '2':
				////currentText.indexOf('cash')>=0 
				if($(this).data('category')=='Cash'){
					$(this).show();
					if(currentText.indexOf('cash')>=0 ){
					//currentText.indexOf('cash')
						selectedIndexExpense=$(this).val();
					}
				}
				
				/* if(currentText.indexOf('undeposited funds')>=0){
					$(this).show();
					if($(this).data('category')=='Cash'){
						selectedIndexExpense=$(this).val();
					}
				} */
				
				break;
				case '3':
				/*edited on 2/2/2018 according to Robert*/
				if(($(this).data('category')=='Credit Card') || ($(this).data('category')=='Accounts Payable' && $(this).data('type')=='Liability') || ($(this).data('type')=='Asset' && $(this).data('category')=='Bank')){
					$(this).show();
					if(currentText.indexOf('accounts payable')>=0){
						selectedIndexExpense=$(this).val();
					}
				}
				break;
				case '4':
				if(($(this).data('type')=='Asset') && ($(this).data('category')=='Bank')){
					$(this).show();
					if(selectedIndexExpense==0){
						selectedIndexExpense=$(this).val();
					}
				}
				break;
				case '5':
				/*edited on 2/2/2018 according to Robert*/
				if(($(this).data('type')=='Asset') && ($(this).data('category')=='Bank')){
					$(this).show();
					if(selectedIndexExpense==0){
						selectedIndexExpense=$(this).val();
					}
				}
				if(currentText.indexOf('accounts payable')>=0){
					$(this).show();
				}
				if(currentText.indexOf('cash')>=0){
					$(this).show();
				}
				break;
				case '7':
				if(($(this).data('type')=='Liability') && ($(this).data('category')=='Accounts Payable')){
					$(this).show();
					if(selectedIndexExpense==0){
						selectedIndexExpense=$(this).val();
					}
				}
				break;
			}
		});
		/*Added on 1/26/2018 add ( || fnctype=='') also */
		if(fnctype=='add' || typeof  fnctype==="undefined" || fnctype==''){
		//alert(selectedIndexExpense);
		$("#Account_auto_id").val(selectedIndexExpense);
		}
		
		selectedIndexExpense=0;
	}
	
	//get last client payment
	function getLastClientPayment(slideTitle){
		
		getClientPayments(JOBID,'client');
		getMaterialPayments(JOBID,'material');
		getLaborPayments(JOBID,'labor');
		getMiscPayments(JOBID,'misc');
		getManagerPayments(JOBID,'manager');
		getSalesPayments(JOBID,'salesrep');
		
		/* switch(slideTitle){
			case 'Add Client Expense':
			getClientPayments(JOBID,'client');
			break;
			case 'Edit Client Expense':
			getClientPayments(JOBID,'client');
			break;
			
			case 'Add Material Expense':
			getMaterialPayments(JOBID,'material');
			break;
			case 'Edit Material Expense':
			getMaterialPayments(JOBID,'material');
			break;
			
			case 'Add Labor Expense':
			getLaborPayments(JOBID,'labor');
			break;
			case 'Edit Labor Expense':
			getLaborPayments(JOBID,'labor');
			break;
			
			case 'Add Misc Expense':
			getMiscPayments(JOBID,'misc');
			break;
			case 'Edit Misc Expense':
			getMiscPayments(JOBID,'misc');
			break;
			
			case 'Add Manager Expense':
			getManagerPayments(JOBID,'manager');
			break;
			case 'Edit Manager Expense':
			getManagerPayments(JOBID,'manager');
			break;
			
			default:
			getSalesPayments(JOBID,'salesrep');
			break;
		} */
		viewLeftJob();
	}
	
	//get last edited result
	function getEditedClientPayment(slideTitle,id){
		var notesClone=$('.notesHtmlClone').html();
		getClientPayments(JOBID,'client');
		getMaterialPayments(JOBID,'material');
		getLaborPayments(JOBID,'labor');
		getMiscPayments(JOBID,'misc');
		getManagerPayments(JOBID,'manager');
		getSalesPayments(JOBID,'salesrep');
		/* switch(slideTitle){
			case 'Edit Client Expense':
			getClientPayments(JOBID,'client');
			break;
			case 'Edit Material Expense':
			getMaterialPayments(JOBID,'material');
			break;
			case 'Edit Labor Expense':
			getLaborPayments(JOBID,'labor');
			break;
			case 'Edit Misc Expense':
			getMiscPayments(JOBID,'misc');
			break;
			case 'Edit Manager Expense':
			getManagerPayments(JOBID,'manager');
			break;
			default:
			getSalesPayments(JOBID,'salesrep');
			break;
		} */
		viewLeftJob();
	}
	
	//get vendor html content
	function getEmpType(empid ,payment_id ){
		$.ajax({
			type: "POST",
			url:  "<?php echo base_url()?>jobpayment/getRecipient/"+empid+"/"+payment_id,
			data: {job_base_id : '<?php echo $JobBaseID?>'},
			success: function(resp){
				$('#People_div').html(resp);	
				$('#People_div_2').html(resp);	
				$('#People_div_3').html(resp);	
			}
	    });
	}
	



	//delete payment common slide
	 
	function  deleteSlidePayment(th, url, amt, type ,totalAmt, id){
	
			$('#delContentDiv').empty();
		$('#delContentModal').modal('hide');
		/*$.ajax({
			type:'get',
			url:'<?php echo base_url()?>jobs/getPaymentNote/'+id,
			datatype:'text/html',
			success:function(response){
				$('#notesContentDiv').html(response);
				$('#notesContentModal').modal('show');
			}
		});*/
		
		if(IsSubscriptionOver == 'yes') {
			$('#subscriptionOverMessage').modal('show');       
			return false;
		}
		
		var message = "Are you sure you want to delete this payment?";
			
		if(type!=''){
		
			var message = "Deleting $"+amt+" payment will result in the removal of related payments included in $"+totalAmt+" "+type+".";
			if(type=='split_check'){
			var message = "Deleting $"+amt+" payment will result in the removal of related payments included in $"+totalAmt+" split check.";
			}
			
			$.ajax({
				type:'get',
				url:'<?php echo base_url()?>jobs/split_dep_payment/'+id+'/'+type,				
				datatype:'text/html',
				success:function(response){		
				
					$('#alert_msg').html(message);
					$('#delContentDiv').html(response);
					//$('#delContentModal').modal('show');
					$('#delContentModal').modal({
					  backdrop: 'static',
					  keyboard: false
					})
					.one('click', '#delete', function(e) {
					 deleteOnConfirm(th, url,id);
					 
					});
					
				}
			});
		
		}else{
		
			if(confirm(message)){
				deleteOnConfirm(th, url,id);
			}
		
		}
		
	}
	
	
	function deleteOnConfirm(th, url,Payid){
	
		$.ajax({
				url:url,
				success: function(data,textStatus, xhr)
				{
					if(xhr.status==200){
						var total=$(th).parents('table').prev('.modified_head').find('.view-job-payment-list-span').text();
						console.log(total);
						var currentTotal=$(th).parent().prev().text().replace("$", "");
						if(currentTotal.indexOf('(Refund)')>=0){
							currentTotal=currentTotal.replace('(Refund)','');
							currentTotal="-"+Math.abs(currentTotal);
						}
						console.log(currentTotal);
						if(Number(currentTotal)>Number(total)){
							var total=Number(currentTotal.replace(',',''))-Math.abs(Number(total.replace(',','')));
						}else{
							var total=Number(total.replace(',',''))-Math.abs(Number(currentTotal.replace(',','')));
						}
						$(th).parents('table').prev('.modified_head').find('.view-job-payment-list-span').text(((!isNaN(parseFloat(total)))?parseFloat(total).toFixed(2):'0.00'));
						if(th=='paymentRec'){
						$("#paymentRec"+Payid).remove();
						}else{
						$(th).parents('tr').remove();
						}
						
					}
					viewLeftJob();
				}     
			});
	
	}
	
	
	
	function deleteSlidePayment_backup(th, url, amt, type ,totalAmt, id ){
	
	
		if(IsSubscriptionOver == 'yes') {
			$('#subscriptionOverMessage').modal('show');       
			return false;
		}
		
		var message = "Are you sure you want to delete this payment?";
		
		if(type!=''){
		
		var message = "Deleting $"+amt+" payment will result in the removal of related payments included in $"+totalAmt+" "+type+".";
		
			$.ajax({
				type:'get',
				url:'<?php echo base_url()?>jobs/split_dep_payment/'+id+'/'+type,
				
				data: {type:'text/htm'},	
				success:function(response){				
					//$('#payment_record_for_delete').html(response);
					$('#NotifyContentDiv').modal('show'); 
					//$('#NotifyContentDiv').html("test").modal();	
					/* $('#NotifyContentDiv').modal({
					  backdrop: 'static',
					  keyboard: false
					})
					.one('click', '#delete', function(e) {
					  alert('yes');
					}); */
					
					
				}
			});
		
		}
	
		return;
		
		
	
		
		return false;
	}
	
	var saveagain = 0;
	/* edited on 2-08-2018*/
	function submitaddpaymentform(isReloadable = false){
		
		var slideTitle=$('.panel_title').text();
		var paymentSubmitType='';
		if(APPENDPAYMENTELEMENT=='jobViewClientPayment'){
			paymentSubmitType='Client';
		}else{
			paymentSubmitType='Expense';
		}
		
		if($("#save_payment_type").val()=='edit'){
		var url = $('#addpayment').attr('action').replace('add','edit/'+$("#payment_id").val());
		}else{
		var url = $('#addpayment').attr('action');
		} 
		
		if($('#addpayment').parsley().validate()){
		
			if(save_payment == 0){
			return false;
			}
			save_payment = 0;
		
			$.ajax({
				url:url,
				type: "post",
				dataType: "json",
				data:$('#addpayment').serialize()+"&paymentSubmitType="+paymentSubmitType,
				success: function(data,textStatus, xhr){
					/* if(data!=''){
					alert(data);
					}else */
					if(xhr.status==200){
						
						<?php 
						if(MAINPAGENAME=='finance'){
						?>
						getAccountPayments(data.payment_id);
						<?php }else{ ?>
						getLastClientPayment(slideTitle);
						<?php } ?>
						
						if(saveagain == 1){
							hideRightSlide();
						}
						/* updated on 1-31-2018 */
						/* edited on 2-08-2018*/
						if(isReloadable){
							window.location.reload();
						}						
					}
				}     
			}); 
		} 
	
	}
	
	
	function submitaddinvoiceform(){
		
		var slideTitle=$('.panel_title').text();
		var paymentSubmitType='';
		
		if($("#save_payment_type").val()=='edit'){
		var url = $('#addInvoice').attr('action').replace('add','edit');
		}else{
		var url = $('#addInvoice').attr('action');
		} 
		var url = url+'/'+$("#maininvoice_id").val();
		//alert(url);return false;
		
		//alert($('#addInvoice').parsley().validate());
		if($('#addInvoice').parsley().validate()){
		
			if(save_invoice == 0){
			return false;
			}
			save_invoice = 0;
		
			$.ajax({
				url:url,
				type: "post",
				dataType: "json",
				data:$('#addInvoice').serialize()+"&paymentSubmitType="+paymentSubmitType,
				success: function(data,textStatus, xhr){
					/* if(data!=''){
					alert(data);
					}else */
					if(xhr.status==200){
						
						//getInvoices(data.payment_id);
						//getClientPayments(JOBID,'invoice');
						getPaymentsAjax(JOBID,'invoice');
						if(saveagain == 1){
							hideRightSlide();
						}
					}
				}     
			}); 
		} 
	
	}
	
	//add payment
	$(document).on("click","form#addpayment button.double_btn.greenbtn",function(e) {
	
		
		e.preventDefault();
		saveagain = 1;
		/* edited on 2-08-2018*/
		var isReloadable = <?php echo $currentMethod == 'accounts' ?  1 : 0; ?>;
		
		submitaddpaymentform(isReloadable);
		/* if($("#save_payment_type").val()=='edit'){
		submiteditpaymentform();
		hideRightSlide();
		
		}else{
		
		
		} */
		
	
	});
	
	
	//add payment
	$(document).on("click","form#addInvoice button.double_btn.greenbtn",function(e) {
	
		e.preventDefault();
		saveagain = 1;
		submitaddinvoiceform();
		
	
	});
	
	//add payment and another also
	$(document).on("click","form#addInvoice button.single_btn.greenbtn",function(e) {
		
		e.preventDefault();
		saveagain = 0;
		submitaddinvoiceform();
		
		//addClientPayment('<?php echo site_url('jobpayment/add/'.$JobRecord[0]['JobBaseID'].'?param=');?>'+$("#paramvalue").val(),$('.show_right_panel h1.panel_title').html().replace('Edit','Add'),APPENDPAYMENTELEMENT);
		new_invoice('<?php echo site_url('jobs/addinvoice/'.$JobRecord[0]['JobBaseID']);?>','Add Invoice','jobViewClientPayment');
		
	});
	
	
	//add payment and another also
	$(document).on("click","form#addpayment button.single_btn.greenbtn",function(e) {
		
		e.preventDefault();
		saveagain = 0;
		submitaddpaymentform();
		/* if($("#save_payment_type").val()=='edit'){
		submiteditpaymentform();
		
		}else{
		
		
		} */
		addClientPayment('<?php echo site_url('jobpayment/add/'.$JobRecord[0]['JobBaseID'].'?param=');?>'+$("#paramvalue").val(),$('.show_right_panel h1.panel_title').html().replace('Edit','Add'),APPENDPAYMENTELEMENT);
		
		
	});
	
	
	
	$(document).on("click","#salesRepSaveJObPayment",function(){
		var slideTitle=$('.panel_title').text();
		var paymentSubmitType='';
		if(APPENDPAYMENTELEMENT=='jobViewClientPayment'){
			paymentSubmitType='Client';
		}else{
			paymentSubmitType='Expense';
		}
		if($('#addpayment').parsley().validate()){
			$.ajax({
				url:$('#addpayment').attr('action'),
				type: "post",
				data:$('#addpayment').serialize()+"&paymentSubmitType="+paymentSubmitType,
				success: function(data,textStatus, xhr){
					if(xhr.status==200){
						getLastClientPayment(slideTitle);
						hideRightSlide();
					}
				}     
			});
		}
	});
	
	
	//delete invoice 
	function deleteInvoicePayment(id){
		$('#delContentDiv').empty();
		$('#delContentModal').modal('hide');
		
		var message = "Are you sure you want to delete this Invoice?";
		//type!=''
		
		if(confirm(message)){
			/* var message = "Deleting $"+amt+" payment will result in the removal of related payments included in $"+totalAmt+" "+type+".";
			if(type=='split_check'){
			var message = "Deleting $"+amt+" payment will result in the removal of related payments included in $"+totalAmt+" split check.";
			} */
			//+'/'+type
			$.ajax({
				type:'get',
				url:'<?php echo base_url()?>jobs/delete_invoice/'+id,				
				datatype:'text/html',
				success:function(response){		
					getPaymentsAjax(JOBID,'invoice');
					/* $('#alert_msg').html(message);
					$('#delContentDiv').html(response);
					//$('#delContentModal').modal('show');
					$('#delContentModal').modal({
					  backdrop: 'static',
					  keyboard: false
					})
					.one('click', '#delete', function(e) {
					 deleteOnConfirm(th, url,id);
					 
					}); */
					
				}
			});
		
		}
		
		
	}
	
	
	
	//CANCEL BUTTON FUNCTIONALITY
	$(document).on("click","form#addpayment button.double_btn.redbtn,form#addInvoice button.double_btn.redbtn,form#editpayment button.double_btn.redbtn",function(e) {
		e.preventDefault();
		hideRightSlide();		
	});
	
	
	$(document).on("click","form#addInvoice button.redbtn.invoice_delete",function(e) {
		e.preventDefault();
		
		//hideRightSlide();
		//deleteInvoicePayment(th, url, amt, type, totalAmt, id);
		var invoiceid = $("#maininvoice_id").val();
		if(invoiceid!=''){
		deleteInvoicePayment(invoiceid);
		hideRightSlide();
		}else{
		alert('This invoice does not exist in database');
		}
		
	});
	
	function submiteditpaymentform(){
		
		var slideTitle=$('.panel_title').text();
		var paymentSubmitType='';
		if(APPENDPAYMENTELEMENT=='jobViewClientPayment'){
			paymentSubmitType='Client';
		}else{
			paymentSubmitType='Expense';
		}
		if($('#editpayment').parsley().validate()){
		
			/* $.post("<?php echo site_url('jobs/getremainingpayment');?>/<?php echo $JobBaseID; ?>/client",{'amount':$('#amount').val(),'exiting_balance':$('#exiting_balance').val()},function(data){
			//alert("Hello");
				if($("#check_refund:checked").val() && data){
				alert('Amount should not grater than $'+data);
				return false;
				}else{ */
					$.ajax({
						url:$('#editpayment').attr('action'),
						type: "post",
						data:$('#editpayment').serialize()+"&paymentSubmitType="+paymentSubmitType,
						success: function(data,textStatus, xhr){
						/* if(data!=''){
							
							alert(data);
							return false;
							}else */
							if(xhr.status==200){
								
								<?php 
								if(MAINPAGENAME=='finance'){
								?>
								getAccountPayments(slideTitle);
								<?php }else{ ?>
								getEditedClientPayment(slideTitle,HIDDENPAYMENTID);
								<?php } ?>
								
								//
								
							}
						} 
						
					});
			/* 	}
			}); */
			
		}
	
	}
	
	//edit payment
	$(document).on("click","form#editpayment button.double_btn.greenbtn",function(e) {
		e.preventDefault();
		submiteditpaymentform();
		hideRightSlide();
	});
	
	$(document).on("click","form#editpayment button.single_btn.greenbtn",function(e) {
	
		e.preventDefault();
		submiteditpaymentform();
		//alert($('.show_right_panel h1.panel_title').html());
		addClientPayment('<?php echo site_url('jobpayment/add/'.$JobRecord[0]['JobBaseID'].'?param=');?>'+$("#paramvalue").val(),$('.show_right_panel h1.panel_title').html().replace('Edit','Add'),APPENDPAYMENTELEMENT);
		
	});
	
	
    //MODAL POP SHOWN	
	$(document).on("click","#row_modal_1",function(){
		$('form#addpayment div#myModal_1').modal('show');
		$('form#editpayment div#myModal_1').modal('show');
	});
	$(document).on("click","#jobCapperJoballchecknum",function(){
	
		$('form#addpayment div#myModal_allchecknum_Option').modal('show');
		$('form#editpayment div#myModal_allchecknum_Option').modal('show');
	});
		
	//quick add save
	$(document).on('click','#QuickAddSave',function() {
		var selectedSalesPersonText = $( "#sales_person_popup option:selected" ).text();
		var selectedSalesPersonValue = $( "#sales_person_popup option:selected" ).val();
		$("#sales_person").val(selectedSalesPersonText);
		$("#recipient").val(selectedSalesPersonValue);
		$('form#addpayment div#myModal_1').modal('hide');
	});
	//quick add sales
	$(document).on('click','#QuickAddSales',function() {
		var formId=$(this).parents('form').attr('id');
		var filter = /^[\w\-\.\+]+\@[a-zA-Z0-9\.\-]+\.[a-zA-z0-9]{2,4}$/;
		$("#addtype").val('Salesperson');
		$("#PeopleType").val('Salesperson');
		$("#Person-Commission-Option").hide();
		var AddPeopleType = $("#addtype").val();
		if(AddPeopleType=='Salesperson'){ 
			$("#Person-Commission-Option").show();
		}
		var EmailAddress = $("form#"+formId+" input#EmailAddress").val();
		var LastName = $("form#"+formId+" input#LastName").val();
		var FirstName = $("form#"+formId+" input#FirstName").val();
		if(FirstName == ''){
			$("form#"+formId+" input#FirstName").css('border-color','red');
			return false;
		}else{
			$("form#"+formId+" input#FirstName").css('border-color','');
		}
		if(LastName == ''){
			$("form#"+formId+" input#LastName").css('border-color','red');
			return false;
		}else{
			$("form#"+formId+" input#LastName").css('border-color','');
		}
		if (EmailAddress!='' && !filter.test(EmailAddress)) {
		    $("form#"+formId+" input#EmailAddress").css('border-color','red');
		    $("form#"+formId+" input#EmailAddress").focus();
		    return false;
		}else{
      		$("form#"+formId+" input#EmailAddress").css('border-color','');
      	}
			
		//ajax function
      	$.ajax({    
			type: "POST",
          	url:  "<?php echo site_url('jobs/addpeople');?>",
			data: {FirstName : FirstName,LastName : LastName,EmailAddress : EmailAddress, PeopleType : AddPeopleType},
          	dataType: "json",					
          	success: function(data){ 
				if(AddPeopleType == 'Salesperson'){
          			$('#sales_person_popup').append($('<option>', {
	                    value: data,
	                    text: FirstName+' '+LastName, 
	                }));
					$('#recipient').val(data);
					$('#sales_person').val(FirstName+' '+LastName);
          		} 
          	}
        });
		$('#myModal_AddSalesRep').modal('hide');
	});
		
	//accountAction method
	function accountAction(targetID,pageaction,objectID,typeVal){  		
		$('#ajax_account_form').modal('show'); 
		$("#QuickAccountDelete").hide();  
	}
	
	//getAllNotes
	function getAllNotes(id){
		$('#notesContentDiv').empty();
		$('#notesContentModal').modal('hide');
		$.ajax({
			type:'get',
			url:'<?php echo base_url()?>jobs/getJobNotes/'+id,
			datatype:'text/html',
			success:function(response){
				$('#notesContentDiv').html(response);
				$('#notesContentModal').modal('show');
			}
		});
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
		
	//edit client with ajax
	function editClientAjax(url){
		$('.right_panel h1.panel_title').text('Edit Client');
		showRightSlide();
		jobEditClient(url);
	}
	
	//paymentViewClient ajax request
	function jobEditClient(ur){
		$.ajax({
  			url : ur,
  			datatype: "text/html",
			success: function( data ) {
				var html=$.parseHTML(data);
				var viewHTML=$(html).find('#add_clientpage').html();
				$('.panel_title').after("<div class='container'>"+viewHTML+"</div>");
				$('.right_panel.show_right_panel form h3.title').remove();
				$('.right_panel.show_right_panel form .col-md-100 div.col-md-50').addClass('col-md-slide100');
				$("#phone_number").mask("(999)-999-9999");
				var formUrl=$('#first_name').parents('form').attr('action');
				var newUrl=formUrl.replace('/edit-client','/client/editClientAjax');	
				$('#first_name').parents('form').attr('action',newUrl);
				var formUrl=$('#first_name').parents('form').attr('action');
				$('.right_panel.show_right_panel form .col-lg-100 button').attr('type','button');
				$('.right_panel.show_right_panel form .col-lg-100 button.blackbtn').hide();
				$('#loading-jobcapper-slide').fadeOut(1000);
			}
  		});
		return false;
	}
	
	//temp save phone html
	function temp_save(){
		var area_code = $('#area_code').val();	var phone_number = $('#phone_number').val();
		var phone_type = $('#phone_type').val();
		var countnum = $('#countnum').val();
		if(area_code == ''){
			 $('#area_code').css('border-color','red');
			return false;
		}else{
			 $('#area_code').css('border-color','');
		}
		if(phone_number == ''){
			$('#phone_number').css('border-color','red');
			return false;
		}else{
		$('#phone_number').css('border-color','');
		}
		var result = phone_number.split('(');
		var explode_area_code = result[1];	
		var AllInfo = explode_area_code.replace(')', '');
		area_code = AllInfo.substr(0, 3);	
		phone_number = phone_number.replace(')', '');
		phone_number = phone_number.replace('(', '');
		phone_number = phone_number.substr(4, 10);
		$('#msg').append('<div id="phone_'+countnum+'" class="clas_colrmd col-md-100 PhoneNumberOuter text-left"><div class="col-md-50 PhoneNumber"><input type="hidden" id="areacode'+countnum+'" name="areacode_new['+countnum+']" value="'+area_code+'">('+area_code+')-<input type="hidden" id="phonenumber'+countnum+'" name="phonenumber_new['+countnum+']" value="'+phone_number+'">'+phone_number+'</div><div class="col-md-30 PhoneNumber"><input type="hidden" id="phonetype'+countnum+'" name="phonetype_new['+countnum+']" value="'+phone_type+'">'+phone_type+'</div><div class="col-md-20 PhoneNumber"><a id="edit_'+countnum+'" href="javascript:void(0)" onclick="edit_phone('+countnum+')" class="btn btn-info btn-xs" >Edit</a> <a id="delphone_'+countnum+'" class="btn btn-danger btn-xs" href="javascript:void(0)" onclick="remove_rec('+countnum+')">Delete</a></div></div>');
		countnum ++;
		$('#countnum').val(countnum);
		$('#area_code').val('');
		$('#phone_number').val('');
	}
	
	//remove temp phone
	function remove_rec(num){
		if (confirm("Are you sure you want to delete?")) {
			$("#phone_"+num).remove();
			$('#area_code').val('');
			$('#phone_number').val('');
			enable_save();
		}
		return false;
	}
	
	//cancel phone button click
	$(document).on('click','#cancel_phone',function() {
		$('#area_code').val('');
		$('#phone_number').val('');
		$('#area_code').css('border-color','');
		$('#phone_number').css('border-color','');
		enable_save();
	});
	
	//edit phone method
	function edit_phone(pos) {
		var $area_code = jQuery('#area_code');
		var $phone_number = jQuery('#phone_number');
		var $phone_type = jQuery('#phone_type');
		var $edit_area_code = jQuery('#areacode'+pos);
		var $edit_phone_number = jQuery('#phonenumber'+pos);
		var $edit_phone_type = jQuery('#phonetype'+pos);
		$area_code.val($edit_area_code.val());
		$phone_number.val('('+$edit_area_code.val()+')-'+$edit_phone_number.val());
		$phone_type.val($edit_phone_type.val());
		enable_edit(pos);
	}
	
	//edit temp save
	function edit_temp_save(pos) {
		var area_code = jQuery('#area_code');
		var phone_number = jQuery('#phone_number');
		var phone_type = jQuery('#phone_type');
		var edit_area_code = jQuery('#areacode'+pos);
		var edit_phone_number = jQuery('#phonenumber'+pos);
		var edit_phone_type = jQuery('#phonetype'+pos);
		var phone_number_val = jQuery('#phone_number').val();	var area_code_val = jQuery('#area_code').val();	var result =  phone_number_val.split('(');	var explode_area_code = result[1];	var AllInfo = explode_area_code.replace(')', '');	area_code_val = AllInfo.substr(0, 3);	phone_number_val = phone_number_val.replace(')', '');phone_number_val = phone_number_val.replace('(', '');
		phone_number_val = phone_number_val.substr(4, 10);
		phone_number.val(phone_number_val)
		edit_area_code.parent().html('<input type="hidden" id="areacode'+pos+'" name="areacode['+pos+']" value="'+area_code_val+'"><input type="hidden" id="phonenumber'+pos+'" name="phonenumber['+pos+']" value="'+phone_number_val+'">('+area_code_val+')-'+phone_number_val+'');
		edit_phone_type.parent().html('<input type="hidden" id="phonetype'+pos+'" name="phonetype['+pos+']" value="'+phone_type.val()+'">'+phone_type.val()+'');
		$('#phone_number').val('');
		$('#area_code').val('');
		enable_save(pos);
	}
	
	//checkvalid before client edit submit form
	function checkvalid(){
		var filter = /^[\w\-\.\+]+\@[a-zA-Z0-9\.\-]+\.[a-zA-z0-9]{2,4}$/;
		var first_name = $('#first_name').val();var last_name = $('#last_name').val();
		var zip = $('#zipcode').val();
		var emailaddress = $('#email').val();
		var clientid = $('#ClientID').val();
		if (typeof clientid === "undefined") {
			clientid = '';
		}	
		$("#name_error").hide();
		if(first_name == ''){
			$('#first_name').css('border-color','red');
			$( "#first_name" ).focus();
			return false;
		}else{}	
		if(last_name == ''){		 
			$('#last_name').css('border-color','red');		 $( "#last_name" ).focus();		return false;	
		}	
		if(zip != '' && !$.isNumeric(zip)){
			$('#zipcode').css('border-color','red');
		}
		if (emailaddress!='' && !filter.test(emailaddress)) {
			$('#email').css('border-color','red');
			$( "#email" ).focus();
			return false;
		}
		var formUrl=$('#first_name').parents('form').attr('action');
		var formData=$('#first_name').parents('form').serialize();
		
		var fullName=$('#first_name').val()+" "+$('#last_name').val();
		updateClientAjax(formUrl,formData,fullName);
	}

	//enable edit and enable save
	function enable_edit(pos){
		jQuery('#submit_phone').val('Update');
		jQuery('#cancel_phone').hide();
		jQuery('#submit_phone').attr('onclick', "edit_temp_save('"+pos+"')");
	}
	function enable_save(){
		jQuery('#cancel_phone').show();
		jQuery('#submit_phone').val('Save');
		jQuery('#submit_phone').attr('onclick', "temp_save()");
	}
	
	//updateClientAjax
	function updateClientAjax(ur,datas,fullName){
		$.ajax({
  			url : ur,
			type:'post',
			data:datas,
  			datatype: "text/html",
			success: function( data ) {
				if(data='updated'){
					$('#viewJobClientName').text(fullName);
					hideRightSlide();
				}
			}
  		});
	}
	
	//addSalesJobView
	var ASSIGNEDSALESPERSON=0;
	function addSalesJobView(id){
		ASSIGNEDSALESPERSON=id;
		showRightSlide();
		$('.show_right_panel h1.panel_title').text('Assign Salesperson');
		$('#assignedSalesPersonJob').show();
		$('#loading-jobcapper-slide').fadeOut(1000);
	}
	
	//assign sales person into db ajax
	function assignedSalesPerson(){
		var sales_person=jQuery.makeArray($('#sales_person_job_view').val());
		$.ajax({
  			url : '<?php echo base_url()?>jobs/assignedSalesPerson/'+ASSIGNEDSALESPERSON,
			type:'post',
			data:{sales_person:sales_person},
  			datatype: "text/html",
			 success: function( data ) {
				if(data='saved'){
					hideRightSlide();
				}
			}
  		});
	}
	
	//paymentTypeMethod
	//paymentTypeMethod('Client','Add');
	function paymentTypeMethod(type,action){
		$.ajax({
			url:'<?php echo base_url()?>jobpayment/getPaymentTypeHtml',
			type: "post",
			data:{type:type,action:action},
			async: false
		});
	}
	
	//viewLeftJob
	function viewLeftJob(){
		var href="<?php echo current_url()?>";
		var jobId=href.substr(href.lastIndexOf('/') + 1);
		$.ajax({
			url:'<?php echo base_url()?>jobs/viewjob_left/'+jobId,
			success: function(data){
				if(data!=''){
					$("#dynamicJobViewLeft").html(data);
				}
			}
		});
	}
	
	// change_payment_account for changing accounts
	function  change_payment_account(th){
		var selected = $(th).find('option:selected');
       var category = selected.data('category');
	   ((category=='Bank')?$("#makeDepositClientPayment").fadeIn():$("#makeDepositClientPayment").fadeOut());
	}
	
	//make deposit client payment
	$(document).on("click","#makeDepositClientPayment",function(){
		var slideTitle=$('.panel_title').text();
		var paymentSubmitTypes='';
		if(APPENDPAYMENTELEMENT=='jobViewClientPayment'){
			paymentSubmitTypes='ClientDeposit';
		}
		if($('#addpayment').parsley().validate()){
					
			/* $.post("<?php echo site_url('jobs/getremainingpayment');?>/<?php echo $JobBaseID; ?>/client",{'amount':$('#amount').val(),'exiting_balance':$('#exiting_balance').val()},function(data){
				if(data && $("#check_refund:checked").val()){
				alert('Amount should not grater than '+data);
				return false;
				}else{ */
					$.ajax({
						url:$('#addpayment').attr('action'),
						type: "post",
						data:$('#addpayment').serialize()+"&paymentSubmitType="+paymentSubmitTypes,
						success: function(data,textStatus, xhr){
							if(xhr.status==200){
								getLastClientPayment(slideTitle);
								hideRightSlide();
							}
						}     
					});
				
				/* }
			}); */
			
			
			
		}
	});
	
	//add crew click
	function new_crew(id){
		showRightSlide();
		$('.show_right_panel div.container').remove();
		$('#btnSubmitCrew').val('Add');
		$('#JobCrewID').val('');
		$('#crewCommissionSalesForm')[0].reset();
		$('#crewAssignmentDropdown').prop('selectedIndex',0);
		$('#crewPeopleDropdown').prop('selectedIndex',0);
		$('.show_right_panel h1.panel_title').text('Add Crew');
		$('#crewSectionAdd').show();
		$('#loading-jobcapper-slide').fadeOut(1000);
	}
	
	//add crew click
	function new_invoice(urls,title,appendId){
		save_invoice = 1;
		
		showRightSlide();
		$('.show_right_panel h1.panel_title').text(title);
		
		$.ajax({
			url:urls ,
			type: "get",
			async: false,
			success: function(data){		
				if(data==''){
					window.location.href="<?php echo base_url()?>login";
					return false;
				}
				
				
		
				$('#loading-jobcapper-slide').fadeOut(1000);
				var result=$.parseHTML(data);
				var html=$(result).find('#add_venderpage').html();
				$('.show_right_panel div.container').remove();
				if($('.empty_row_payment').length>0){
					$('.empty_row_payment').remove();
				}
				$('.panel_title').after(html);
				$(".slider_txt input,.slider_txt select,.slider_txt textarea").focus(function() {
					$(this).closest('.slider_content_row').addClass("focused");
				});
				$(".slider_txt input,.slider_txt select,.slider_txt textarea").blur(function() {
					$(this).closest('.slider_content_row').removeClass("focused");
				});
				$(".accordion").accordion({
					collapsible: true, 
					autoHeight: false, 
					animated: 'swing',
					changestart: function(event, ui) {
						child.accordion("activate", false); 
					},
					activate: function(event, ui) {
						var scrollTop = $(".accordion").scrollTop();
						if(!ui.newHeader.length) return;
						var top = $(ui.newHeader).offset().top;
						$("html,body").animate({
							scrollTop: scrollTop + top - 35
						}, "fast");
		
					}
				});
				$('.mobile_only_table .table_head_parent .table_row .table_head').each(function(){
					var currentThIndex=$(this).index();
					var currentThText=$(this).text();
					var elemnt=parseInt(currentThIndex)+1;
					$(".mobile_only_table .table_data_parent .table_row .table_data:nth-child("+elemnt+")").append("<span class='responsive_headings'>"+currentThText+"</span>");
				});
				
				if(appendId=='jobViewClientPayment'){				 
					if($("#payment_type").val() == '<?php echo PAYMENT_TYPE_CHECK;?>'){
						$("#Account_auto_id").val(<?php echo $UndepositedID;?>);
					}				 
				 }
				
				
				recitype = selectPayCategory(appendId);
	
				$("#recipient").find("option.misc_data").hide();
				$("#recipient").find("option."+recitype+"data").show();
				
				
				$("#splitcheck").click(function(){
				
					if ($(this).is(':checked')) {
						$("#splitcheckoption").show();
					}else{
						$("#splitcheckoption").hide();
					}

				});
				
				var mainjobid= $("#main_job_id").val();
				
				$("#jobamount").html(sumjq('.jobamount'+mainjobid));
				$("#totalamount").html(sumjq('.totalamount'));
				
				
				$('#jobCapperJoballchecknum').click( function() { 
					$("#myModal_allchecknum_Option").modal('show');
					
				}); 
				
				$('.tbl-accordion-nested').each(function(){
				
				  var thead = $(this).find('thead');
				  var tbody = $(this).find('tbody');
				  
				  tbody.hide();
				  thead.click(function(){
					tbody. slideToggle();
				  })
				});
				
				//datepicker
				$('.datepicker_field_input').datepicker({
					changeYear: true,
					
				});
				//datepicker_field
				$(".datepicker_field").click(function(){ $('.datepicker_field_input').datepicker().datepicker( "show" );});
				//$(".datepicker_field:last").click(function(){ $('.datepicker_field_input:last').datepicker().datepicker( "show" );});
				
				$("#payment_date_add").datepicker();
				$( "#payment_date_add" ).datepicker( "option", "dateFormat", "m/d/y" );
				$("#payment_date_edit").datepicker();
			    $( "#payment_date_edit" ).datepicker( "option", "dateFormat", "m/d/y" );
			    $("#payment_date_add").datepicker('setDate', new Date());
				$('.viewJobTopHeader').find('.heading-type-main').remove();
				$('.mrgnnHeadtitle').remove();
				$('form#addpayment a#row_modal_1').attr('data-target','myModal_1_sales');
				$('form#addpayment a#jobCapperJoballchecknum').attr('data-target','myModal_allchecknum_Option');
				$('#Account_auto_id').parents('.slider_content_row').prev().show();
				$('#Account_auto_id').parents('.slider_content_row').prev().prev().show();
				
				
				$("input[name='expense_account_id']").val('Contract Labor');
				$('#Account_id').val('<?php echo PAYMENT_CATEGORY_DEFAULT_SUBCONTROCTOR_PAYMENT_ID;?>');
				if($(".perMask").length){
				$(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});
				}
				if($(".curMask").length){
				$(".curMask").maskMoney({thousands:',', decimal:'.', allowZero:true, prefix: ' $'});
				}
				if($(".phone_number").length){
				$(".phone_number").mask("(999)-999-9999");
				}
				
				//$('#amount').focus(); 
				$('#recipient').focus(); 
					$('#sales_person').autocomplete({
						source: function( request, response ) {
							$.ajax({
								url : '<?php echo site_url('jobpayment/sales_person_autocomplete');?>',
								dataType: "json",
								method: 'post',
								data: {
									sales_person_name: request.term,
								},
								success: function( data ) {
									response( $.map( data, function( item ) {
										return {
											label: item.PersonName  ,
											value: item.PersonName ,
											data : item
										}
									}));
								}
							});
						},
						autoFocus: true, 
						minLength: 0,
						select: function( event, ui ) {	
							$('#recipient').val(ui.item.data.PersonID);		
						}	
					});
			}     
		});
		
	}
	
	//getPeopleList(this will get people according to current value)
	function getPeopleList(th){
		var currentVal=$(th).val();
		$('#crewPeopleDropdown option').hide();
		$('#crewPeopleDropdown option:first').show();
		$('#crewPeopleDropdown').find('option[data-value="' + currentVal + '"]').show();
	}
	
	//submit crew button functionality
	$(document).on("click","#btnSubmitCrew",function(){
		
		var fd=new FormData();
		var peopleElement='crewPeopleDropdown';
		var assignElement='crewAssignmentDropdown';
		var jobId=$('#JobCrewJobID').val();
		var id=$('#JobCrewID').val();
		$('#'+peopleElement+'Error').text(' ');
		$('#'+assignElement+'Error').text(' ');
		if($('#'+assignElement).val()=='Role'){
			$('#'+assignElement+'Error').text('Please select role');
			return false;
		}
		if($('#'+peopleElement).val()=='Select Person'){
			$('#'+peopleElement+'Error').text('Please select person');
			return false;
		}
		var crewCommissionType=$('#crewCommissionType').find(":selected").val();
		if(crewCommissionType==''){
			$('#crewComissionDropdownError').text('Checked one option');
			return false;
		}
		if(crewCommissionType){ fd.append('crewCommissionType',crewCommissionType); }
		fd.append('RoleID',$('#'+assignElement).val());
		fd.append('JobID',jobId);
		fd.append('PersonID',$('#'+peopleElement).val());
		fd.append('ID',id);
		fd.append('FlatDrawOnContractAmount',$('#FlatDrawOnContractAmount').val());
		fd.append('DrawOnContractAmount',$('#DrawOnContractAmount').val());
		fd.append('FlatDrawOnClientPayments',$('#FlatDrawOnClientPayments').val());
		fd.append('DrawOnClientPayments',$('#DrawOnClientPayments').val());
		fd.append('FlatOverheadCosts',$('#FlatOverheadCosts').val());
		fd.append('OverheadCosts',$('#OverheadCosts').val());
		fd.append('FlatCommOnGross',$('#FlatCommOnGross').val());
		fd.append('CommissionOnGross',$('#CommissionOnGross').val());
		fd.append('FlatCommOnProfit',$('#FlatCommOnProfit').val());
		fd.append('CommissionOnProfit',$('#CommissionOnProfit').val());
		fd.append('paymentSettingsID',$('#paymentSettingsID').val());
		addCrewMember(fd);
	});
	
	//add crew member ajax functionality
	function addCrewMember(formData){
		$.ajax({
			type:'post',
			url:jobCapperBaseUrl+'jobs/addCrewMember',
			data:formData,
			cache: false,
			contentType: false,
			processData: false,
			datatype:'text/html',
			success:function(response){
				if(response){
					hideRightSlide();
					$('#SuccessAddCrew').text(response).fadeOut(2000);
					getCrewListHtml();
				}
			}
		});
	}
	
	//get crew list html ajax functionality
	function getCrewListHtml(){
		var currentJobBase='<?php echo $this->uri->segment(2)?>';
		$.ajax({
			url:jobCapperBaseUrl+'jobs/getAllJobAssignment/'+currentJobBase,
			datatype:'text/html',
			success:function(response){
				if(response){
					$('#crewListTableBody').html(response);
				}
			}
		});
	}
	
	//delete_crew
	function delete_crew(id){
		if (confirm("Are you sure you want to delete?")) {
			$.ajax({
				url:jobCapperBaseUrl+'jobs/deleteCrewMember/'+id,
				datatype:'text/html',
				success:function(response){
					if(response){
						hideRightSlide();
						$('#SuccessDeleteCrew').text(response).fadeOut(2000);
						getCrewListHtml();
					}
				}
			});
		}
	}
	
	//delete_crew
	function edit_crew(id){
		if (id) { getDetailCrew(id);}
	}
	
	
	//getDetailCrew
	function getDetailCrew(id){
		if (id) {
			$('#crewCommissionSalesForm')[0].reset();
			$.ajax({
				url:jobCapperBaseUrl+'jobs/getCrewMember/'+id,
				datatype:'json',
				success:function(crewDetail){
					if(crewDetail!='' || crewDetail!=null){
						var crewDetail=$.parseJSON(crewDetail);
						$('#btnSubmitCrew').val('Edit');
						
						$.each(crewDetail,function(index,value){
							$("#"+index).val(value);
							if(index=='crewPeopleDropdown'){
								$("#JobCrewPeopleHidden").val(value);
							}
							if(index=='crewCommissionType'){
							(value=='custom')?$('#crewCommissionSales').show():$('#crewCommissionSales').hide();
								$('#crewCommissionType').val(value);
							}
							
						});
						showRightSlide();
						$('.show_right_panel div.container').remove();
						$('.show_right_panel h1.panel_title').text('Edit Crew');
						$('#crewSectionAdd').show();
						$('#loading-jobcapper-slide').fadeOut(1000);
					}
				}
			});
		}
	}
	
	//crewCommissionType choice dropdown change
	$(document).on("change","#crewCommissionType",function(){
		var crewCommissionType=$(this).find(':selected').val();
		(crewCommissionType=='custom')?$('#crewCommissionSales').show():$('#crewCommissionSales').hide();
	});
	
	
	
	
	</script>

    