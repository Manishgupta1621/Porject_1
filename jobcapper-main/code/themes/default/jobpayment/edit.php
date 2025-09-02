<?php include 'paymentJS.php';
$pageFrom = $this->input->get('param');
//pr($paymentData);die;
$pageFroms= $this->input->get('from');
$pageParam = $this->input->get('param');
if(isset($pageFroms) && $pageFroms!="") {
	$actionUrl = site_url('jobpayment/edit/'.$payment_id.'?from=view&param='.$pageParam);
}else {
	$actionUrl = site_url('jobpayment/edit/'.$payment_id);
}
if($paymentData[0]['Direction'] == 'Received'){  ?>
<script type="text/javascript">	
$(function() {
validateDirection('Received');
});	
</script>
<?php } ?>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>
<script type="text/javascript">
$(function(){
/* $("#demo2").maskMoney(); */
$(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});
$(".curMask").maskMoney({thousands:'', decimal:'.', allowZero:true, prefix: ' $'});
$("#statustxt").val('');	
});
</script>
<!--------- script for toggle --------->
<script>
				$(document).ready(function(){
					
				
				$(".dropdown").hover(            
					function() {
						$('.dropdown-menu', this).not('.in .dropdown-menu').stop( true, true ).slideDown("fast");
						$(this).toggleClass('open');        
					},
					function() {
						$('.dropdown-menu', this).not('.in .dropdown-menu').stop( true, true ).slideUp("fast");
						$(this).toggleClass('open');       
					}
				);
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
			});
			
		
			</script>
<!--------- script for toggle end --------->

<div id="add_venderpage">
  <div class="container">
    <div class="">
      <div class="col-md-100 col-md-offset-0">
        <?php include 'top-box.php';?>
        <hr>
		
		<!--<div id="" class="scrollable_tabs">
			  <ul class="rtabs rollable" role="tablist" >
				<li class="active"><a data-toggle="tab" href="#tabs-1">Payment</a></li>
				<li><a data-toggle="tab" href="#tabs-2">Split Check</a></li>
				<li><a data-toggle="tab" href="#tabs-3">Invoice</a></li>
			  </ul>
			</div>-->
		
		<div class="slider_content tab-content">
		
		<div id="tabs-1" class="tab-pane active">
		<div id="PrintJobsShowEdit" class="modal fade " role="dialog">
<div class="modal-dialog modal-sm">
    <!-- Modal content-->
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Print Job</h4>
      </div>
      <div class="modal-body">
	  <p id="mail_success_msg" class="success_jc_msg"></p>
        <p>
		<select name="pdf_option_jobs" class="form-control" onchange="pdf_option_jobs_edit(this.value)">
		    <option value="" selected="selected">Select Option</option>
			<option value="viewjobprintedit">Print</option>
			<option value="email">Email </option>
		</select></p>
		
		<p id="OptionEmail" style="display:none;"><input type="text" name="user_email_address" id="user_email_address" value="" class="form-control" placeholder="Email Address"></p>
		<p id="OptionEmailSend" style="display:none;">
		<a href="javascript:void(0)" name="SendEmail" id="SendEmail" onclick="sendPDF();" class="btn greenbtn btn-action btn-mngnno jobbtn">Send Email</a></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn redbtn" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div></div> 
        <form name="editpayment" id="editpayment" method="post" action="<?php echo $actionUrl; ?>">
            <?php echo validation_errors();?>
			<div class="slider_content_row print_check" align="right">
 <a href="javascript:void(0)" onclick="print_jb_edit()" class="btn blackbtn top-margin desktop_only" id="PrintExpensesJobsEdit" title="Print Check"><i class="fa fa-print"></i> &nbsp;Print Check</a>
  </div>
			<div class="slider_content_row">
				<div class="slider_content_row slider_content_row_50">
				  <label>Amount:<span class="text-danger">*</span></label>
				  <div class="slider_txtfield">
					<input type="text" name="amount" id="amount" placeholder="$" maxlength="15" class="form-control curMask" value=" $<?php echo str_replace("-","",$paymentData[0]['Amount']);?>">
					<?php echo form_error('amount','<p class="error">','</p>');?> </div>
					<?php
					$checked = '';
					
					if(trim($paymentData[0]['transtypename']) == '10') { $checked = 'checked="checked"';}
					echo '<input type="checkbox" id="check_refund" name="check_refund" value="1" '.$checked.' /> &nbsp; <span class="redtext">Refund Payment</span>';
					
					?>
					<input type="hidden" id="exiting_balance" name="exiting_balance" value="<?php echo str_replace("-","",$paymentData[0]['Amount']);?>">
				</div>
				<div class="slider_content_row slider_content_row_50 right">
				  <label>Date:<span class="text-danger">*</span></label>
				  <div class="slider_txtfield">
					<input type="text" class="form-control" name="payment_date" id="payment_date_edit"  value="<?php echo mdate($this->config->item('dateFormatString'),strtotime($paymentData[0]['Date']));?>">
					<?php echo form_error('job_date','<p class="error">','</p>');?> </div>
				</div>
			</div>
			
				<?php $styleforCheck = '';	
				if($this->input->post('payment_type') == PAYMENT_TYPE_CHECK){
				$styleforCheck = '';	
				}elseif($this->input->post('payment_type') != PAYMENT_TYPE_CHECK && $this->input->post('payment_type')!="") {
					$styleforCheck = 'style="display:none;"';
				}elseif($paymentData[0]['CheckNum']!="") {
					$styleforCheck = '';
				}else {
				$styleforCheck = 'style="display:none;"';
				}
				?>
				<div class="slider_content_row slider_content_row_50" style="display:none;">
					<label>Payment Type:<span class="text-danger">*</span></label>
					  <div class="slider_txtfield">
						<select class="form-control" name="payment_type" id="payment_type"  onchange="change_payment_type(this.value)">
						  <?php
								foreach($PaymentType as $type) {                                  
									$selectedPaymentType = ''; 
								if($paymentData[0]['PaymentTypeID']=$type['ID']) {                                
									$selectedPaymentType = 'selected="selected"';
								}                                
								if(isset($_POST['payment_type']) && $_POST['payment_type']!="" && $_POST['payment_type']==$type['ID']) {                                
									$selectedPaymentType = 'selected="selected"';
								}
								echo '<option value="'.$type['ID'].'" '.$selectedPaymentType.'>'.$type['Name'].'</option>';
								} ?>
						</select>
						<?php echo form_error('payment_type','<p class="error">','</p>');?> 
					</div>
					
					<div id="splitcheck_div">
					
					<span id="splitcheckoption1" style="display:none">
					<input class="btn greenbtn mrg_btn_top" type="button" value="Browse Split Check" id="jobCapperJoballchecknum">
					</span>
				   </div>
				</div>
				<div class="slider_content_row slider_content_row_50 right" id="payment_check_option" <?php echo $styleforCheck;?> style="display:none;">
				  <label>Check #:<span class="text-danger">*</span></label>
				  <div class="slider_txtfield">
					<input type="text" class="form-control" name="check" id="check" onkeyup="changechecknum()" maxlength="15" value="<?php echo $paymentData[0]['CheckNum'] ?>" data-parsley-required data-parsley-error-message="The Check field is required">
					<?php echo form_error('check','<p class="error">','</p>');?> </div>
					<div id="splitcheckoption" style="display:none">
					<label>Select Split Check:</label>
					<?php
					//print_r($splitpayment);
					//print_r($paymentData[0]);
					//pr();
					?>
					<select id="parentid" name="parentid" onchange="setchecknum(this)">
					<option value="">Add New Split Check</option>
					 <?php 
						if($splitCheckNumAllListDROP){
						foreach($splitCheckNumAllListDROP as $splitdataArr1){
						//<th class="col-md-30">Paid to </th>
						//pr($splitpaymentlist);
						if($splitdataArr1){
						foreach($splitdataArr1 as $splitdata1){
						 /* <td class="col-md-30"><?php echo $splitdata1["Ename"]  ;?></td> */
						?>
						<option data-check="<?php echo $splitdata1["CheckNum"]; ?>" value="<?php echo $splitdata1["ParentID"]; ?>" <?php if($splitdata1["ParentID"]==$splitpayment->ParentID){echo 'selected="selected"';}?>>Split Check <?php echo $splitdata1["ParentID"]; ?> Check #<?php echo $splitdata1["CheckNum"]; ?></option>
						<?php }}}} ?>
						</select>
					</div>	
				</div>
			
		
				<div class="slider_content_row">
				  
				  <div class="slider_txtfield">
					<label class="control-label">Account:<span class="text-danger">*</span> &nbsp;<i class="fa fa-plus"></i></label>
					<select class="form-control" data-parsley-required data-parsley-error-message="Please select account" name="Account_auto_id" id="Account_auto_id">
					  <?php
							foreach($Accountautocomplete as $type) {                                  
									$selectedPaymentType = '';  
									$accountBalance = '$0.00';	
									if($type['Balance']!="" && $type['Balance']!=NULL){
										$accountBalance = '$'.number_format($type['Balance'],2);
									}
									if($type['AccountID']==$paymentData[0]['Credit'] || $type['AccountID']==$paymentData[0]['Debit']){
										$selectedPaymentType='selected=selected';
									}
							echo '<option class="jobcapperAccountJob" value="'.$type['AccountID'].'" '.$selectedPaymentType.' data-category="'.$type['Category'].'" data-type="'.$type['Type'].'" data-type="Expenses">'.$type['Name']." (".$accountBalance.")".'</option>';
							} ?>
					</select>
				  </div>
				  <?php //echo form_error('payment_type','<p class="error">','</p>');?>
				</div>
				<?php if($pageFrom==COMPANY_ROLE_SUBCONTRACTOR || $pageFrom == ROLE_VENDOR || $pageFrom == ROLE_MISCELLANEOUS || $pageFrom == COMPANY_ROLE_SALEPERSON || $pageFrom == COMPANY_ROLE_MANAGER){  ?>
				<div class="slider_content_row">
				  
				  <div class="slider_txtfield">
					<label class="control-label">Expense Category:<span class="text-danger">*</span></label>
					<select name="Account_id" class="form-control  select_dropdown  other_roles_drop">
					<option value="">Select</option>
					<?php foreach($expense_cat as $expense_key=>$expenseval){  
						
					?>
					<option value="<?php echo $expenseval['EntityID'] ?>" <?php if($paymentData[0]['Debit']==$expenseval['EntityID']) { echo "selected" ;} ?> ><?php echo $expenseval['Name'] ?></option>
					<?php } ?>
				  </select>
				  </div>
				  <?php //echo form_error('payment_type','<p class="error">','</p>');?>
				</div>
				<?php } ?>
				
		  
		
            <script>
// function change_payment_type(payment_type_value){
	// $("#payment_check_option").hide();	
	// $('#check').attr('data-parsley-required', 'false');
	// if(payment_type_value == '<?php echo PAYMENT_TYPE_CHECK;?>'){	
		// $('#check').attr('data-parsley-required', 'true');
		// $("#payment_check_option").show();
	// }
// }
</script>
            <?php if($paymentData[0]['CompanyRoleID']!=NULL && $paymentData[0]['CompanyRoleID']!="" && $paymentData[0]['CompanyRoleID']!="0"){
$paymentRecipentTypeID = $paymentData[0]['CompanyRoleID'];
$paymentDirection = 'Paid';
}elseif($paymentData[0]['paymentVendorID']!=NULL && $paymentData[0]['paymentVendorID']!="" &&  $paymentData[0]['paymentVendorID']!="0"){
$paymentDirection = 'Paid';

//$paymentRecipentTypeID = $paymentData[0]['paymentVendorID'];
 $paymentRecipentTypeID = ROLE_VENDOR;
}elseif($paymentData[0]['paymentMiscellaneousID']!=NULL && $paymentData[0]['paymentMiscellaneousID']!="" && $paymentData[0]['paymentMiscellaneousID']!="0"){
//$paymentRecipentTypeID = $paymentData[0]['paymentMiscellaneousID'];
 $paymentRecipentTypeID = ROLE_MISCELLANEOUS;
$paymentDirection = 'Paid';
}else{
$paymentDirection = 'Received';
} ?>
            <input type="hidden" name="recipient_type" value="<?php echo $paymentRecipentTypeID;?>">
            <input type="hidden" name="direction" value="<?php echo $paymentDirection;?>">
            <div id="People_div">
              <?php

//pr($paymentData);die;

$PersonName = '';
$PersonID = '';
 if($paymentData[0]['CompanyRoleID']==COMPANY_ROLE_SALEPERSON) {
if(!empty($salesperson)){
foreach($salesperson as $key => $value){

if($value['PersonID']==$paymentData[0]['paymentPersonID'] ) {
		$PersonName = $value['SalePersonName'];
		$PersonID = $value['PersonID'];
}
if($value['PersonID']==$this->input->post('recipient') ) {
		$PersonName = $value['SalePersonName'];
		$PersonID = $value['PersonID'];
}

}
}

	?>
           
              <div class="slider_content_row">
                <label class="control-label">Sales Rep:<span class="text-danger">*</span></label>
                <div class="slider_txtfield">
                <input type="text" name="sales_person" id="sales_person" class="form-control" value="<?php echo $PersonName;?>"></div>
                <?php echo form_error('recipient','<p class="error">','</p>');?>
                <input type="hidden" name="recipient" id="recipient" value="<?php echo $PersonID;?>">
                </div>
             
              
               <div class="slider_content_row">
               
                <a id="row_modal_1" href="#" class="open-AddDialog double_btn blackbtn" data-id="saleperson_data" data-toggle="modal" data-target="#myModal_1">Browse</a>
                <?php if($user_role_id == USER_ROLE_FREE_USER && $totalcount >= FREE_USER_ADD_LIMIT ){ ?>
                <a id="row_modal_1" href="#" onclick="ShowFreeUserLimitMessage('Salesperson')" class="open-AddSales open-AddDialog double_btn greenbtn" data-id="Add" data-toggle="modal" data-target="#myModal_Add">Add </a>
                <?php }else{ ?>
                <a id="row_modal_1" href="#" class="open-AddSales open-AddDialog double_btn greenbtn" data-id="Salesperson" data-toggle="modal" data-target="#myModal_AddSalesRep"> Add </a>
                <?php } ?>
              </div>
              <?php include 'quickadd.php'; ?>
              <!---- Browse Sales Rep ------>
              <div class="modal fade" id="myModal_1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
                      <h4 id="myModalLabel" class="modal-title">Browse Sales Rep</h4>
                    </div>
                    <div class="modal-body">
                      <div class="row">
                        <div class="form-group" >
                          <label>Sales Rep </label>
                          <select class="form-control" name="sales_person_popup" id="sales_person_popup">
                            <?php 
										if(!empty($salesperson)){
											foreach($salesperson as $key => $saleperson){	$selected = '';
											if($this->input->post('sales_person_popup') == $saleperson['PersonID'] ){
												$selected = 'selected="selected"';
											}					
										echo '<option value="'.$saleperson['PersonID'].'" '.$selected.'>'.$saleperson['SalePersonName'].'</option>';
										}
										}?>
                          </select>
                          <div class="help-block with-errors"></div>
                        </div>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <input class="btn redbtn mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
                      <input class="btn greenbtn mrg_btn_top" type="button" value="Save" id="QuickAddSave">
                    </div>
                  </div>
                </div>
              </div>
              <!--ends Browse Sale Rep Form--> 
              
              <!-- Add Sales Rep -->
              <div class="modal fade" id="myModal_AddSalesRep" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
                      <h4 id="myModalLabel" class="modal-title">Add -Salesperson</h4>
                    </div>
                    <div class="modal-body">
                      <div class="row">
                        <div class="form-group">
                          <label>First Name <span class="color-red">*</span> </label>
                          <input type="text" class="form-control" id="FirstName" placeholder="First Name" >
                          <div class="help-block with-errors"></div>
                        </div>
                        <div class="form-group">
                          <label>Last Name<span class="color-red">*</span></label>
                          <input type="text" class="form-control" id="LastName"  placeholder="Last Name" >
                          <div class="help-block with-errors"></div>
                        </div>
                        <div class="form-group">
                          <label>Email Address</label>
                          <input type="type" class="form-control" id="EmailAddress" placeholder="Email Address" >
                          <div class="help-block with-errors"></div>
                        </div>
                      </div>
                      <input type="hidden" id="addtype" name="addtype" value="">
                    </div>
                    <div class="modal-footer">
                      <input class="btn redbtn mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
                      <input class="btn greenbtn mrg_btn_top" type="button" value="Save" id="QuickAddSales">
                    </div>
                  </div>
                </div>
              </div>
              <!-- ends Add Sale Rep Form -->
              <?php 
			  
			  if($pageFrom==COMPANY_ROLE_SUBCONTRACTOR || $pageFrom == ROLE_VENDOR || $pageFrom == ROLE_MISCELLANEOUS){  ?>
			  <div class="slider_content_row">
			   
				<div class="slider_txtfield">
				   <label class="control-label">Expense Category:<span class="text-danger">*</span></label>
				  <select name="Account_id" class="form-control  select_dropdown  other_roles_drop">
					<option value="">Select</option>
					<?php foreach($expense_cat as $expense_key=>$expenseval){  ?>
					<option value="<?php echo $expenseval['EntityID'] ?>" <?php if($paymentData[0]['CategoryID']==$expenseval['EntityID']) { echo "selected" ;} ?> ><?php echo $expenseval['Name'] ?></option>
					<?php } ?>
				  </select>
				</div>
			  </div>
			  <?php } ?>
              <?php } elseif($paymentData[0]['CompanyRoleID']==COMPANY_ROLE_MANAGER){ ?>
          
                <div class="slider_txtfield">
                  <label class="control-label">Manager:<span class="text-danger">*</span></label>
                  <select class="form-control" name="recipient" id="recipient">
                    <option>Please select</option>
                    <?php 
if(!empty($manager)){
foreach($manager as $key => $value){
$selectedValue = '';
if($value['PersonID']==$paymentData[0]['paymentPersonID'] ) {
$selectedValue = 'selected="selected"';
}
echo '<option value="'.$value['PersonID'].'" '.$selectedValue.' >'.$value['ManagerName'].'</option>';
}

}?>
                  </select>
                  <?php echo form_error('recipient','<p class="error">','</p>');?> </div>
           
              <?php }elseif($paymentData[0]['CompanyRoleID']==COMPANY_ROLE_SUBCONTRACTOR){ ?>
              <div class="slider_content_row">
				<div class="slider_txtfield">
                <label class="control-label">Sub Contractor:<span class="text-danger">*</span></label>
                <select class="form-control" name="recipient" id="recipient">
                  <option>Please select</option>
                  <?php 
if(!empty($subcontractor)){
foreach($subcontractor as $key => $value){
$selectedValue = '';
if($value['PersonID']==$paymentData[0]['paymentPersonID'] ) {
$selectedValue = 'selected="selected"';
}
echo '<option value="'.$value['PersonID'].'" '.$selectedValue.' >'.$value['SubcontractorName'].'</option>';
}
}
?>
                </select>
                <?php echo form_error('recipient','<p class="error">','</p>');?> 
			</div>
			</div>
              
              <!-- Add Labor/SubContractor -->
              <div class="modal fade" id="myModal_AddSubContractor" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
                      <h4 id="myModalLabel" class="modal-title">Add Labor/Subscontractor</h4>
                    </div>
                    <div class="modal-body">
                      <div class="row">
                        <div class="form-group">
                          <label>First Name <span class="color-red">*</span> </label>
                          <input type="text" class="form-control" id="FirstName" placeholder="First Name" >
                          <div class="help-block with-errors"></div>
                        </div>
                        <div class="form-group">
                          <label>Last Name<span class="color-red">*</span></label>
                          <input type="text" class="form-control" id="LastName"  placeholder="Last Name" >
                          <div class="help-block with-errors"></div>
                        </div>
                        <div class="form-group">
                          <label>Email Address</label>
                          <input type="type" class="form-control" id="EmailAddress" placeholder="Email Address" >
                          <div class="help-block with-errors"></div>
                        </div>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <input class="btn redbtn mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
                      <input class="btn greenbtn mrg_btn_top" type="button" value="Save" id="QuickAddSubContractor">
                    </div>
                  </div>
                </div>
              </div>
              <script type="text/javascript">
$(document).ready(function (){
  		$(document).on("click", ".open-AddSales", function () {
		
			$("#FirstName").val('');
            $("#LastName").val('');
            $("#EmailAddress").val('');
			
     	 
	});
	$('#QuickAddSubContractor').click( function() {
			var filter = /^[\w\-\.\+]+\@[a-zA-Z0-9\.\-]+\.[a-zA-z0-9]{2,4}$/;
			var AddPeopleType = $("#addtype").val();
			var EmailAddress = $( "#EmailAddress").val();
			var LastName = $("#LastName").val();
			var FirstName = $("#FirstName").val();
			if(FirstName == ''){
				$('#FirstName').css('border-color','red');
				return false;
			}else{
				$('#FirstName').css('border-color','');
			}
			if(LastName == ''){
				$('#LastName').css('border-color','red');
				return false;
			}else{
				$('#LastName').css('border-color','');
			}
			if (EmailAddress!='' && !filter.test(EmailAddress)) {
		       $('#EmailAddress').css('border-color','red');
		       $( "#EmailAddress" ).focus();
		       return false;
      		}else{
      			$('#EmailAddress').css('border-color','');
      		}
      		$.ajax({    
						type: "POST",
          				url:  "<?php echo site_url('jobs/addpeople');?>",
          				data: {FirstName : FirstName,LastName : LastName,EmailAddress : EmailAddress, PeopleType : 'SubContractor'},
          				dataType: "json",					
          				success: function(data){ 
								$('#recipient').append($('<option>', {
	                            	value: data,
	                            	text: FirstName+' '+LastName, 
	                        	}))
								$('#recipient').val(data);
          				}
          		});
			$('#myModal_AddSubContractor').modal('hide');
      		
		});
  });
	</script>
              <?php }elseif($paymentData[0]['CompanyRoleID']==COMPANY_ROLE_INSURANCEADJUSTER){ ?>
              <div class="slider_content_row" >
                <div class="slider_txtfield">
                  <label class="col-md-20 col-md-offset-10">Insurance Adjuster:<span class="text-danger">*</span></label>
                  <div class=" col-md-40" >
                    <select class="form-control" name="recipient" id="recipient">
                      <option>Please select</option>
                      <?php 											
if(!empty($insurenceadjuster)){													
foreach($insurenceadjuster as $key => $value){
$selectedValue = '';								
if($value['PersonID']==$paymentData[0]['paymentPersonID'] ) {
$selectedValue = 'selected="selected"';
}													
echo '<option value="'.$value['PersonID'].'" '.$selectedValue.' >'.$value['InsuranceAdjusterName'].'</option>';
}											
}										
?>
                    </select>
                  </div>
                  <?php echo form_error('recipient','<p class="error">','</p>');?> </div>
              </div>
              <?php }elseif($paymentData[0]['paymentVendorID']){ ?>
              <div class="slider_content_row" >
                <div class="slider_txtfield">
                  <label class="control-label">Vendor:<span class="text-danger">*</span></label>
                  <select class="form-control" name="recipient" id="recipient">
                    <option>Please select</option>
                    <?php 
if(!empty($vendor)){
foreach($vendor as $key => $value){
$selectedValue = '';
if($value['VendorID']==$paymentData[0]['paymentVendorID']) {
$selectedValue = 'selected="selected"';

}
echo '<option value="'.$value['VendorID'].'" '.$selectedValue.'>'.$value['Name'].'</option>';
}

}						
?>
                  </select>
                  <?php echo form_error('recipient','<p class="error">','</p>');?> </div>
              </div>
              
              <!-- Add Vendor -->
              <div class="modal fade" id="myModal_Addvendor" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
                      <h4 id="myModalLabel" class="modal-title">Add-Vendor</h4>
                    </div>
                    <div class="modal-body">
                      <div class="row">
                        <div class="form-group">
                          <label>Name <span class="color-red">*</span> </label>
                          <input type="text" class="form-control" id="VendorName" placeholder="Vendor Name" >
                          <div class="help-block with-errors error" id="vendor_name_error" ></div>
                        </div>
                        <div class="form-group">
                          <label>Email Address</label>
                          <input type="type" class="form-control" id="EmailAddress" placeholder="Email Address" >
                          <div class="help-block with-errors"></div>
                        </div>
                        <input type="hidden" id="VendorRole" name="VendorRole" value="1">
                      </div>
                      <input type="hidden" id="addtype" name="addtype" value="">
                    </div>
                    <div class="modal-footer">
                      <input class="btn btn-success mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
                      <input class="btn btn-success mrg_btn_top" type="button" value="Save" id="QuickAddVendor">
                    </div>
                  </div>
                </div>
              </div>
              <!-- ends Add Vendor Form --> 
              <!-- Free User Add Limit -->
              <div class="modal fade" id="myModal_Add" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"> </div>
              <script type="text/javascript">

  function checkuniquename(name,vendorid){
		var response = true;	
		$.ajax({
         		type: "POST",
         		url:  "<?php echo site_url('vendor/uniquename');?>",
         		data: {name : name,vendorid:vendorid},
         		async: false,
         		dataType: "json",					
         		success: function(data){
         			if(data == true){
						$("#vendor_name_error").text('The Vendor Name is already exists.');
						response = false;
					}
        		}
          	});
		return response ; 
}



$(document).ready(function (){
  	$(document).on("click", ".open-Addvendor", function () {
			$("#VendorName").val('');           
            $("#EmailAddress").val('');
			var formtype = $(this).data('id');
     		$("#myModal_Addvendor .modal-body #addtype").val(formtype);
     	 
	});
	$('#QuickAddVendor').click( function() {
			var filter = /^[\w\-\.\+]+\@[a-zA-Z0-9\.\-]+\.[a-zA-z0-9]{2,4}$/;
			var AddPeopleType = $("#addtype").val();
			
			var EmailAddress = $( "#EmailAddress").val();
			var VendorName = $("#VendorName").val();
			
			var VendorRole = $( "#VendorRole option:selected" ).val();
			if(VendorName == ''){
				$('#VendorName').css('border-color','red');
				return false;
			}else{
				var check = checkuniquename(VendorName,'');
				if(check == false){
					return false;
				}else{
					$('#VendorName').css('border-color','');
				}
			}
			
			if (EmailAddress!='' && !filter.test(EmailAddress)) {
		       $('#EmailAddress').css('border-color','red');
		       $( "#EmailAddress" ).focus();
		       return false;
      		}else{
      			$('#EmailAddress').css('border-color','');
      		}
      		$.ajax({    
						type: "POST",
          				url:  "<?php echo site_url('jobs/addpeople');?>",
          				data: {FirstName : '',VendorName : VendorName,EmailAddress : EmailAddress, PeopleType : AddPeopleType,VendorRole : VendorRole},
          				dataType: "json",					
          				success: function(data){ 
								
          					if(AddPeopleType == 'Vendor'){
          						$('#recipient').append($('<option>', {
	                            	value: data,
	                            	text: VendorName,
									selected : true,
	                        	}));	
									//sortOptionValue(data);
									
									sortSelectBoxOption('#recipient', 'text', 'asc');

									$("#recipient").val(data);
          					} 
          				}
          		});
			$('#myModal_Addvendor').modal('hide');
      		
		});
  });
  


  
  var sortSelectBoxOption = function (select, attr, order) {
    if(attr === 'text'){
        if(order === 'asc'){
            $(select).html($(select).children('option').sort(function (x, y) {
                return $(x).text().toUpperCase() < $(y).text().toUpperCase() ? -1 : 1;
            }));
            $(select).get(0).selectedIndex = 0;
            //e.preventDefault();
        }// end asc
        if(order === 'desc'){
            $(select).html($(select).children('option').sort(function (y, x) {
                return $(x).text().toUpperCase() < $(y).text().toUpperCase() ? -1 : 1;
            }));
            $(select).get(0).selectedIndex = 0;
           // e.preventDefault();
        }// end desc
    }
};  
</script>
              <?php }elseif($paymentData[0]['paymentMiscellaneousID']!=""){ ?>
              <div class="slider_content_row" >
                <div class="slider_txtfield">
                  <label class="control-label">Miscellaneous or Vendor:<span class="text-danger">*</span></label>
                  <style>
.ui-autocomplete {
z-index: 2150000000 !important;
}
</style>
                  <input type="text" class="form-control entity_name" name="recipient" id="recipient" value="<?php echo $paymentData[0]['miscellaneousName'];?>">
                  <input type="hidden" class="form-control" name="entity_id" id="entity_id" value="<?php echo $paymentData[0]['EntityID']?>">
                  <input type="hidden" class="form-control" name="paymentMiscellaneousID" id="paymentMiscellaneousID" value="<?php echo $paymentData[0]['paymentMiscellaneousID']?>">
                  <SCRIPT>
$('.entity_name').autocomplete({
		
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
			$('.entity_id').val(ui.item.data.EntityID);		
	},
	change: function (event, ui) {
         if (ui.item === null) {              
              $('#entity_id').val('');
         }
       }
		
  });
</script> 
                  <?php echo form_error('recipient','<p class="error">','</p>');?> </div>
              </div>
              <?php }else { ?>
              <?php } ?>
            </div>
            <div class="slider_content_row">
              
              <div class="slider_txtfield">
				<label>Note:</label>
                <textarea class="form-control resizeNone" name="note" id="note"><?php echo $paymentData[0]['Note'] ?></textarea>
              </div>
            </div>
          
          
          <!--End first col--> 
          <!--second col-->
          
          <?php include 'owner-view.php';?>
          
          <!--End Second col-->
          
          
          <?php  if($pageFrom == ROLE_MISCELLANEOUS){ ?>
          <div id="recipitent_div" class="slider_content_row">
            <div class="slider_txtfield">
              <label class="control-label">Recipient:<span class="text-danger">*</span></label>
              <!--<input type="text" class="form-control entity_name" name="recipient" id="recipient" placeholder="Select recipient" data-parsley-required data-parsley-error-message="Recipient field is required">--> 
              <!--<input type="hidden" class="form-control" name="entity_id" id="entity_id" value=''>-->
              <select name='recipient' class='form-control select_dropdown' id="recipient_misc">
                <option value=''>Select Recipient</option>
                <?php foreach($recipitent_list as $res){?>
                <option value='<?php echo $res['Name'].','.$res['EntityID'] ?>' <?php if($res['EntityID']==$paymentData[0]['EntityID']){ echo "selected" ;} ?>><?php echo $res['Name'] ?></option>
                <?php  } ?>
              </select>
            </div>
          </div>
          <?php } ?>
          <div class="slider_content_row">
		    <input type="hidden" name="paramvalue" id="paramvalue" value="<?php echo $_GET["param"];?>">
            <button class="double_btn greenbtn" type="submit">Update Payment</button>
            <button class="double_btn redbtn" type="button" >Cancel</button>
          </div>
		  
		 <div class="slider_content_row">
            <button class="single_btn greenbtn" type="submit">Save and Add another Payment</button>
            
          </div>
		  
        </form>
      
	    </div>
	  
		<?php /* ?>
		<div id="tabs-2" class="tab-pane ">
		 <form name="editpayment" id="editpayment" method="post" action="<?php echo $actionUrl; ?>">
            <?php echo validation_errors();?>
			<div class="slider_content_row">
				<div class="slider_content_row slider_content_row_50">
				  <label>Amount:<span class="text-danger">*</span></label>
				  <div class="slider_txtfield">
					<input type="text" name="amount" id="amount" placeholder="$" maxlength="15" class="form-control curMask" value=" $<?php echo str_replace("-","",$paymentData[0]['Amount']);?>">
					<?php echo form_error('amount','<p class="error">','</p>');?> </div>
					<?php
					$checked = '';
					
					if(trim($paymentData[0]['transtypename']) == '10') { $checked = 'checked="checked"';}
					echo '<input type="checkbox" id="check_refund" name="check_refund" value="1" '.$checked.' /> &nbsp; Refund Payment';
					
					?>
					<input type="hidden" id="exiting_balance" name="exiting_balance" value="<?php echo str_replace("-","",$paymentData[0]['Amount']);?>">
				</div>
				
			</div>
			
				<?php $styleforCheck = '';	
				if($this->input->post('payment_type') == PAYMENT_TYPE_CHECK){
				$styleforCheck = '';	
				}elseif($this->input->post('payment_type') != PAYMENT_TYPE_CHECK && $this->input->post('payment_type')!="") {
					$styleforCheck = 'style="display:none;"';
				}elseif($paymentData[0]['CheckNum']!="") {
					$styleforCheck = '';
				}else {
				$styleforCheck = 'style="display:none;"';
				}
				?>
				
				<?php if($pageFrom==COMPANY_ROLE_SUBCONTRACTOR || $pageFrom == ROLE_VENDOR || $pageFrom == ROLE_MISCELLANEOUS || $pageFrom == COMPANY_ROLE_SALEPERSON || $pageFrom == COMPANY_ROLE_MANAGER){  ?>
				<div class="slider_content_row">
				  
				  <div class="slider_txtfield">
					<label class="control-label">Expense Category:<span class="text-danger">*</span></label>
					<select name="Account_id" class="form-control  select_dropdown  other_roles_drop">
					<option value="">Select</option>
					<?php foreach($expense_cat as $expense_key=>$expenseval){  
						
					?>
					<option value="<?php echo $expenseval['EntityID'] ?>" <?php if($paymentData[0]['Debit']==$expenseval['EntityID']) { echo "selected" ;} ?> ><?php echo $expenseval['Name'] ?></option>
					<?php } ?>
				  </select>
				  </div>
				  <?php //echo form_error('payment_type','<p class="error">','</p>');?>
				</div>
				<?php } ?>
				

            <?php if($paymentData[0]['CompanyRoleID']!=NULL && $paymentData[0]['CompanyRoleID']!="" && $paymentData[0]['CompanyRoleID']!="0"){
$paymentRecipentTypeID = $paymentData[0]['CompanyRoleID'];
$paymentDirection = 'Paid';
}elseif($paymentData[0]['paymentVendorID']!=NULL && $paymentData[0]['paymentVendorID']!="" &&  $paymentData[0]['paymentVendorID']!="0"){
$paymentDirection = 'Paid';

//$paymentRecipentTypeID = $paymentData[0]['paymentVendorID'];
 $paymentRecipentTypeID = ROLE_VENDOR;
}elseif($paymentData[0]['paymentMiscellaneousID']!=NULL && $paymentData[0]['paymentMiscellaneousID']!="" && $paymentData[0]['paymentMiscellaneousID']!="0"){
//$paymentRecipentTypeID = $paymentData[0]['paymentMiscellaneousID'];
 $paymentRecipentTypeID = ROLE_MISCELLANEOUS;
$paymentDirection = 'Paid';
}else{
$paymentDirection = 'Received';
} ?>
            <input type="hidden" name="recipient_type" value="<?php echo $paymentRecipentTypeID;?>">
            <input type="hidden" name="direction" value="<?php echo $paymentDirection;?>">
            <div id="People_div_2">
              <?php

//pr($paymentData);die;

$PersonName = '';
$PersonID = '';
 if($paymentData[0]['CompanyRoleID']==COMPANY_ROLE_SALEPERSON) {
if(!empty($salesperson)){
foreach($salesperson as $key => $value){

if($value['PersonID']==$paymentData[0]['paymentPersonID'] ) {
		$PersonName = $value['SalePersonName'];
		$PersonID = $value['PersonID'];
}
if($value['PersonID']==$this->input->post('recipient') ) {
		$PersonName = $value['SalePersonName'];
		$PersonID = $value['PersonID'];
}

}
}

	?>
           
              <div class="slider_content_row">
                <label class="control-label">Sales Rep:<span class="text-danger">*</span></label>
                <div class="slider_txtfield">
                <input type="text" name="sales_person" id="sales_person" class="form-control" value="<?php echo $PersonName;?>"></div>
                <?php echo form_error('recipient','<p class="error">','</p>');?>
                <input type="hidden" name="recipient" id="recipient" value="<?php echo $PersonID;?>">
                </div>
             
              
               <div class="slider_content_row">
               
                <a id="row_modal_1" href="#" class="open-AddDialog double_btn blackbtn" data-id="saleperson_data" data-toggle="modal" data-target="#myModal_1">Browse</a>
                <?php if($user_role_id == USER_ROLE_FREE_USER && $totalcount >= FREE_USER_ADD_LIMIT ){ ?>
                <a id="row_modal_1" href="#" onclick="ShowFreeUserLimitMessage('Salesperson')" class="open-AddSales open-AddDialog double_btn greenbtn" data-id="Add" data-toggle="modal" data-target="#myModal_Add">Add </a>
                <?php }else{ ?>
                <a id="row_modal_1" href="#" class="open-AddSales open-AddDialog double_btn greenbtn" data-id="Salesperson" data-toggle="modal" data-target="#myModal_AddSalesRep"> Add </a>
                <?php } ?>
              </div>
              <?php include 'quickadd.php'; ?>
              <!---- Browse Sales Rep ------>
              <div class="modal fade" id="myModal_1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
                      <h4 id="myModalLabel" class="modal-title">Browse Sales Rep</h4>
                    </div>
                    <div class="modal-body">
                      <div class="row">
                        <div class="form-group" >
                          <label>Sales Rep </label>
                          <select class="form-control" name="sales_person_popup" id="sales_person_popup">
                            <?php 
										if(!empty($salesperson)){
											foreach($salesperson as $key => $saleperson){	$selected = '';
											if($this->input->post('sales_person_popup') == $saleperson['PersonID'] ){
												$selected = 'selected="selected"';
											}					
										echo '<option value="'.$saleperson['PersonID'].'" '.$selected.'>'.$saleperson['SalePersonName'].'</option>';
										}
										}?>
                          </select>
                          <div class="help-block with-errors"></div>
                        </div>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <input class="btn redbtn mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
                      <input class="btn greenbtn mrg_btn_top" type="button" value="Save" id="QuickAddSave">
                    </div>
                  </div>
                </div>
              </div>
              <!--ends Browse Sale Rep Form--> 
              
              <!-- Add Sales Rep -->
              <div class="modal fade" id="myModal_AddSalesRep" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
                      <h4 id="myModalLabel" class="modal-title">Add -Salesperson</h4>
                    </div>
                    <div class="modal-body">
                      <div class="row">
                        <div class="form-group">
                          <label>First Name <span class="color-red">*</span> </label>
                          <input type="text" class="form-control" id="FirstName" placeholder="First Name" >
                          <div class="help-block with-errors"></div>
                        </div>
                        <div class="form-group">
                          <label>Last Name<span class="color-red">*</span></label>
                          <input type="text" class="form-control" id="LastName"  placeholder="Last Name" >
                          <div class="help-block with-errors"></div>
                        </div>
                        <div class="form-group">
                          <label>Email Address</label>
                          <input type="type" class="form-control" id="EmailAddress" placeholder="Email Address" >
                          <div class="help-block with-errors"></div>
                        </div>
                      </div>
                      <input type="hidden" id="addtype" name="addtype" value="">
                    </div>
                    <div class="modal-footer">
                      <input class="btn redbtn mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
                      <input class="btn greenbtn mrg_btn_top" type="button" value="Save" id="QuickAddSales">
                    </div>
                  </div>
                </div>
              </div>
              <!-- ends Add Sale Rep Form -->
              <?php 
			  
			  if($pageFrom==COMPANY_ROLE_SUBCONTRACTOR || $pageFrom == ROLE_VENDOR || $pageFrom == ROLE_MISCELLANEOUS){  ?>
			  <div class="slider_content_row">
			   
				<div class="slider_txtfield">
				   <label class="control-label">Expense Category:<span class="text-danger">*</span></label>
				  <select name="Account_id" class="form-control  select_dropdown  other_roles_drop">
					<option value="">Select</option>
					<?php foreach($expense_cat as $expense_key=>$expenseval){  ?>
					<option value="<?php echo $expenseval['EntityID'] ?>" <?php if($paymentData[0]['CategoryID']==$expenseval['EntityID']) { echo "selected" ;} ?> ><?php echo $expenseval['Name'] ?></option>
					<?php } ?>
				  </select>
				</div>
			  </div>
			  <?php } ?>
              <?php } elseif($paymentData[0]['CompanyRoleID']==COMPANY_ROLE_MANAGER){ ?>
          
                <div class="slider_txtfield">
                  <label class="control-label">Manager:<span class="text-danger">*</span></label>
                  <select class="form-control" name="recipient" id="recipient">
                    <option>Please select</option>
                    <?php 
if(!empty($manager)){
foreach($manager as $key => $value){
$selectedValue = '';
if($value['PersonID']==$paymentData[0]['paymentPersonID'] ) {
$selectedValue = 'selected="selected"';
}
echo '<option value="'.$value['PersonID'].'" '.$selectedValue.' >'.$value['ManagerName'].'</option>';
}

}?>
                  </select>
                  <?php echo form_error('recipient','<p class="error">','</p>');?> </div>
           
              <?php }elseif($paymentData[0]['CompanyRoleID']==COMPANY_ROLE_SUBCONTRACTOR){ ?>
              <div class="slider_content_row">
				<div class="slider_txtfield">
                <label class="control-label">Sub Contractor:<span class="text-danger">*</span></label>
                <select class="form-control" name="recipient" id="recipient">
                  <option>Please select</option>
                  <?php 
if(!empty($subcontractor)){
foreach($subcontractor as $key => $value){
$selectedValue = '';
if($value['PersonID']==$paymentData[0]['paymentPersonID'] ) {
$selectedValue = 'selected="selected"';
}
echo '<option value="'.$value['PersonID'].'" '.$selectedValue.' >'.$value['SubcontractorName'].'</option>';
}
}
?>
                </select>
                <?php echo form_error('recipient','<p class="error">','</p>');?> 
			</div>
			</div>
              
              <!-- Add Labor/SubContractor -->
              <div class="modal fade" id="myModal_AddSubContractor" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
                      <h4 id="myModalLabel" class="modal-title">Add Labor/Subscontractor</h4>
                    </div>
                    <div class="modal-body">
                      <div class="row">
                        <div class="form-group">
                          <label>First Name <span class="color-red">*</span> </label>
                          <input type="text" class="form-control" id="FirstName" placeholder="First Name" >
                          <div class="help-block with-errors"></div>
                        </div>
                        <div class="form-group">
                          <label>Last Name<span class="color-red">*</span></label>
                          <input type="text" class="form-control" id="LastName"  placeholder="Last Name" >
                          <div class="help-block with-errors"></div>
                        </div>
                        <div class="form-group">
                          <label>Email Address</label>
                          <input type="type" class="form-control" id="EmailAddress" placeholder="Email Address" >
                          <div class="help-block with-errors"></div>
                        </div>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <input class="btn redbtn mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
                      <input class="btn greenbtn mrg_btn_top" type="button" value="Save" id="QuickAddSubContractor">
                    </div>
                  </div>
                </div>
              </div>
             
			 <?php }elseif($paymentData[0]['CompanyRoleID']==COMPANY_ROLE_INSURANCEADJUSTER){ ?>
              <div class="slider_content_row" >
                <div class="slider_txtfield">
                  <label class="col-md-20 col-md-offset-10">Insurance Adjuster:<span class="text-danger">*</span></label>
                  <div class=" col-md-40" >
                    <select class="form-control" name="recipient" id="recipient">
                      <option>Please select</option>
                      <?php 											
if(!empty($insurenceadjuster)){													
foreach($insurenceadjuster as $key => $value){
$selectedValue = '';								
if($value['PersonID']==$paymentData[0]['paymentPersonID'] ) {
$selectedValue = 'selected="selected"';
}													
echo '<option value="'.$value['PersonID'].'" '.$selectedValue.' >'.$value['InsuranceAdjusterName'].'</option>';
}											
}										
?>
                    </select>
                  </div>
                  <?php echo form_error('recipient','<p class="error">','</p>');?> </div>
              </div>
              <?php }elseif($paymentData[0]['paymentVendorID']){ ?>
              <div class="slider_content_row" >
                <div class="slider_txtfield">
                  <label class="control-label">Vendor:<span class="text-danger">*</span></label>
                  <select class="form-control" name="recipient" id="recipient">
                    <option>Please select</option>
                    <?php 
if(!empty($vendor)){
foreach($vendor as $key => $value){
$selectedValue = '';
if($value['VendorID']==$paymentData[0]['paymentVendorID']) {
$selectedValue = 'selected="selected"';

}
echo '<option value="'.$value['VendorID'].'" '.$selectedValue.'>'.$value['Name'].'</option>';
}

}						
?>
                  </select>
                  <?php echo form_error('recipient','<p class="error">','</p>');?> </div>
              </div>
              
              <!-- Add Vendor -->
              <div class="modal fade" id="myModal_Addvendor" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
                      <h4 id="myModalLabel" class="modal-title">Add-Vendor</h4>
                    </div>
                    <div class="modal-body">
                      <div class="row">
                        <div class="form-group">
                          <label>Name <span class="color-red">*</span> </label>
                          <input type="text" class="form-control" id="VendorName" placeholder="Vendor Name" >
                          <div class="help-block with-errors error" id="vendor_name_error" ></div>
                        </div>
                        <div class="form-group">
                          <label>Email Address</label>
                          <input type="type" class="form-control" id="EmailAddress" placeholder="Email Address" >
                          <div class="help-block with-errors"></div>
                        </div>
                        <input type="hidden" id="VendorRole" name="VendorRole" value="1">
                      </div>
                      <input type="hidden" id="addtype" name="addtype" value="">
                    </div>
                    <div class="modal-footer">
                      <input class="btn btn-success mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
                      <input class="btn btn-success mrg_btn_top" type="button" value="Save" id="QuickAddVendor">
                    </div>
                  </div>
                </div>
              </div>
              <!-- ends Add Vendor Form --> 
              <!-- Free User Add Limit -->
              <div class="modal fade" id="myModal_Add" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"> </div>
              
			  <?php }elseif($paymentData[0]['paymentMiscellaneousID']!=""){ ?>
              <div class="slider_content_row" >
                <div class="slider_txtfield">
                  <label class="control-label">Miscellaneous or Vendor:<span class="text-danger">*</span></label>
                  <style>
.ui-autocomplete {
z-index: 2150000000 !important;
}
</style>
                  <input type="text" class="form-control entity_name" name="recipient" id="recipient" value="<?php echo $paymentData[0]['miscellaneousName'];?>">
                  <input type="hidden" class="form-control" name="entity_id" id="entity_id" value="<?php echo $paymentData[0]['EntityID']?>">
                  <input type="hidden" class="form-control" name="paymentMiscellaneousID" id="paymentMiscellaneousID" value="<?php echo $paymentData[0]['paymentMiscellaneousID']?>">
                  
				  <?php echo form_error('recipient','<p class="error">','</p>');?> </div>
              </div>
              <?php }else { ?>
              <?php } ?>
            </div>
            <div class="slider_content_row">
              
              <div class="slider_txtfield">
				<label>Note:</label>
                <textarea class="form-control resizeNone" name="note" id="note"><?php echo $paymentData[0]['Note'] ?></textarea>
              </div>
            </div>
          
          
          <!--End first col--> 
          <!--second col-->
          
          <?php include 'owner-view.php';?>
          
          <!--End Second col-->
          
          
          <?php  if($pageFrom == ROLE_MISCELLANEOUS){ ?>
          <div id="recipitent_div" class="slider_content_row">
            <div class="slider_txtfield">
              <label class="control-label">Recipient:<span class="text-danger">*</span></label>
              <!--<input type="text" class="form-control entity_name" name="recipient" id="recipient" placeholder="Select recipient" data-parsley-required data-parsley-error-message="Recipient field is required">--> 
              <!--<input type="hidden" class="form-control" name="entity_id" id="entity_id" value=''>-->
              <select name='recipient' class='form-control  select_dropdown'>
                <option value=''>Select Recipitent</option>
                <?php foreach($recipitent_list as $res){
					   ?>
                <option value='<?php echo $res['Name'].','.$res['EntityID'] ?>' <?php if($res['EntityID']==$paymentData[0]['EntityID']){ echo "selected" ;} ?>><?php echo $res['Name'] ?></option>
                <?php  } ?>
              </select>
            </div>
          </div>
          <?php } ?>
          <div class="slider_content_row">
		    <input type="hidden" name="paramvalue" id="paramvalue" value="<?php echo $_GET["param"];?>">
            <button class="double_btn greenbtn" type="submit">Update Payment</button>
            <button class="double_btn redbtn" type="button" >Cancel</button>
          </div>
		  
		 <div class="slider_content_row">
            <button class="single_btn greenbtn" type="submit">Save and Add another Payment</button>
            
          </div>
		  
        </form>
      
		
		</div>
		
		
		<div id="tabs-3" class="tab-pane ">
		 <form name="editpayment" id="editpayment" method="post" action="<?php echo $actionUrl; ?>">
            <?php echo validation_errors();?>
			<div class="slider_content_row">
				<div class="slider_content_row slider_content_row_50">
				  <label>Amount:<span class="text-danger">*</span></label>
				  <div class="slider_txtfield">
					<input type="text" name="amount" id="amount" placeholder="$" maxlength="15" class="form-control curMask" value=" $<?php echo str_replace("-","",$paymentData[0]['Amount']);?>">
					<?php echo form_error('amount','<p class="error">','</p>');?> </div>
					<?php
					$checked = '';
					
					if(trim($paymentData[0]['transtypename']) == '10') { $checked = 'checked="checked"';}
					echo '<input type="checkbox" id="check_refund" name="check_refund" value="1" '.$checked.' /> &nbsp; Refund Payment';
					
					?>
					<input type="hidden" id="exiting_balance" name="exiting_balance" value="<?php echo str_replace("-","",$paymentData[0]['Amount']);?>">
				</div>
				<div class="slider_content_row slider_content_row_50 right">
				  <label>Date:<span class="text-danger">*</span></label>
				  <div class="slider_txtfield">
					<input type="text" class="form-control" name="payment_date" id="payment_date_edit"  value="<?php echo mdate($this->config->item('dateFormatString'),strtotime($paymentData[0]['Date']));?>">
					<?php echo form_error('job_date','<p class="error">','</p>');?> </div>
				</div>
			</div>
			
				<?php $styleforCheck = '';	
				if($this->input->post('payment_type') == PAYMENT_TYPE_CHECK){
				$styleforCheck = '';	
				}elseif($this->input->post('payment_type') != PAYMENT_TYPE_CHECK && $this->input->post('payment_type')!="") {
					$styleforCheck = 'style="display:none;"';
				}elseif($paymentData[0]['CheckNum']!="") {
					$styleforCheck = '';
				}else {
				$styleforCheck = 'style="display:none;"';
				}
				?>
				<div class="slider_content_row slider_content_row_50">
					<label>Payment Type:<span class="text-danger">*</span></label>
					  <div class="slider_txtfield">
						<select class="form-control" name="payment_type" id="payment_type"  onchange="change_payment_type(this.value)">
						  <?php
								foreach($PaymentType as $type) {                                  
									$selectedPaymentType = ''; 
								if($paymentData[0]['PaymentTypeID']=$type['ID']) {                                
									$selectedPaymentType = 'selected="selected"';
								}                                
								if(isset($_POST['payment_type']) && $_POST['payment_type']!="" && $_POST['payment_type']==$type['ID']) {                                
									$selectedPaymentType = 'selected="selected"';
								}
								echo '<option value="'.$type['ID'].'" '.$selectedPaymentType.'>'.$type['Name'].'</option>';
								} ?>
						</select>
						<?php echo form_error('payment_type','<p class="error">','</p>');?> 
					</div>
					
					<div id="splitcheck_div">
					
					<span id="splitcheckoption1" style="display:none">
					<input class="btn greenbtn mrg_btn_top" type="button" value="Browse Split Check" id="jobCapperJoballchecknum">
					</span>
				   </div>
				</div>
				<div class="slider_content_row slider_content_row_50 right" id="payment_check_option" <?php echo $styleforCheck;?> >
				  <label>Check #:<span class="text-danger">*</span></label>
				  <div class="slider_txtfield">
					<input type="text" class="form-control" name="check" id="check" onkeyup="changechecknum()" maxlength="15" value="<?php echo $paymentData[0]['CheckNum'] ?>" data-parsley-required data-parsley-error-message="The Check field is required">
					<?php echo form_error('check','<p class="error">','</p>');?> </div>
					<div id="splitcheckoption" style="display:none">
					<label>Select Split Check:</label>
					<?php
					//print_r($splitpayment);
					//print_r($paymentData[0]);
					//pr();
					?>
					<select id="parentid" name="parentid" onchange="setchecknum(this)">
					<option value="">Add New Split Check</option>
					 <?php 
						if($splitCheckNumAllListDROP){
						foreach($splitCheckNumAllListDROP as $splitdataArr1){
						//<th class="col-md-30">Paid to </th>
						//pr($splitpaymentlist);
						if($splitdataArr1){
						foreach($splitdataArr1 as $splitdata1){
						 //<td class="col-md-30"><?php echo $splitdata1["Ename"]  ;?></td> 
						?>
						<option data-check="<?php echo $splitdata1["CheckNum"]; ?>" value="<?php echo $splitdata1["ParentID"]; ?>" <?php if($splitdata1["ParentID"]==$splitpayment->ParentID){echo 'selected="selected"';}?>>Split Check <?php echo $splitdata1["ParentID"]; ?> Check #<?php echo $splitdata1["CheckNum"]; ?></option>
						<?php }}}} ?>
						</select>
					</div>	
				</div>
		
				<div class="slider_content_row">
				  
				  <div class="slider_txtfield">
					<label class="control-label">Account:<span class="text-danger">*</span> &nbsp;<i class="fa fa-plus"></i></label>
					<select class="form-control" data-parsley-required data-parsley-error-message="Please select account" name="Account_auto_id" id="Account_auto_id">
					  <?php
							foreach($Accountautocomplete as $type) {                                  
									$selectedPaymentType = '';  
									$accountBalance = '$0.00';	
									if($type['Balance']!="" && $type['Balance']!=NULL){
										$accountBalance = '$'.number_format($type['Balance'],2);
									}
									if($type['AccountID']==$paymentData[0]['Credit'] || $type['AccountID']==$paymentData[0]['Debit']){
										$selectedPaymentType='selected=selected';
									}
							echo '<option class="jobcapperAccountJob" value="'.$type['AccountID'].'" '.$selectedPaymentType.' data-category="'.$type['Category'].'" data-type="'.$type['Type'].'" data-type="Expenses">'.$type['Name']." (".$accountBalance.")".'</option>';
							} ?>
					</select>
				  </div>
				  <?php //echo form_error('payment_type','<p class="error">','</p>');?>
				</div>
				<?php if($pageFrom==COMPANY_ROLE_SUBCONTRACTOR || $pageFrom == ROLE_VENDOR || $pageFrom == ROLE_MISCELLANEOUS || $pageFrom == COMPANY_ROLE_SALEPERSON || $pageFrom == COMPANY_ROLE_MANAGER){  ?>
				<div class="slider_content_row">
				  
				  <div class="slider_txtfield">
					<label class="control-label">Expense Category:<span class="text-danger">*</span></label>
					<select name="Account_id" class="form-control  select_dropdown  other_roles_drop">
					<option value="">Select</option>
					<?php foreach($expense_cat as $expense_key=>$expenseval){  
						
					?>
					<option value="<?php echo $expenseval['EntityID'] ?>" <?php if($paymentData[0]['Debit']==$expenseval['EntityID']) { echo "selected" ;} ?> ><?php echo $expenseval['Name'] ?></option>
					<?php } ?>
				  </select>
				  </div>
				  <?php //echo form_error('payment_type','<p class="error">','</p>');?>
				</div>
				<?php } ?>
				
		  
		
            <?php if($paymentData[0]['CompanyRoleID']!=NULL && $paymentData[0]['CompanyRoleID']!="" && $paymentData[0]['CompanyRoleID']!="0"){
$paymentRecipentTypeID = $paymentData[0]['CompanyRoleID'];
$paymentDirection = 'Paid';
}elseif($paymentData[0]['paymentVendorID']!=NULL && $paymentData[0]['paymentVendorID']!="" &&  $paymentData[0]['paymentVendorID']!="0"){
$paymentDirection = 'Paid';

//$paymentRecipentTypeID = $paymentData[0]['paymentVendorID'];
 $paymentRecipentTypeID = ROLE_VENDOR;
}elseif($paymentData[0]['paymentMiscellaneousID']!=NULL && $paymentData[0]['paymentMiscellaneousID']!="" && $paymentData[0]['paymentMiscellaneousID']!="0"){
//$paymentRecipentTypeID = $paymentData[0]['paymentMiscellaneousID'];
 $paymentRecipentTypeID = ROLE_MISCELLANEOUS;
$paymentDirection = 'Paid';
}else{
$paymentDirection = 'Received';
} ?>
            <input type="hidden" name="recipient_type" value="<?php echo $paymentRecipentTypeID;?>">
            <input type="hidden" name="direction" value="<?php echo $paymentDirection;?>">
            <div id="People_div_3">
              <?php

//pr($paymentData);die;

$PersonName = '';
$PersonID = '';
 if($paymentData[0]['CompanyRoleID']==COMPANY_ROLE_SALEPERSON) {
if(!empty($salesperson)){
foreach($salesperson as $key => $value){

if($value['PersonID']==$paymentData[0]['paymentPersonID'] ) {
		$PersonName = $value['SalePersonName'];
		$PersonID = $value['PersonID'];
}
if($value['PersonID']==$this->input->post('recipient') ) {
		$PersonName = $value['SalePersonName'];
		$PersonID = $value['PersonID'];
}

}
}

	?>
           
              <div class="slider_content_row">
                <label class="control-label">Sales Rep:<span class="text-danger">*</span></label>
                <div class="slider_txtfield">
                <input type="text" name="sales_person" id="sales_person" class="form-control" value="<?php echo $PersonName;?>"></div>
                <?php echo form_error('recipient','<p class="error">','</p>');?>
                <input type="hidden" name="recipient" id="recipient" value="<?php echo $PersonID;?>">
                </div>
             
              
               <div class="slider_content_row">
               
                <a id="row_modal_1" href="#" class="open-AddDialog double_btn blackbtn" data-id="saleperson_data" data-toggle="modal" data-target="#myModal_1">Browse</a>
                <?php if($user_role_id == USER_ROLE_FREE_USER && $totalcount >= FREE_USER_ADD_LIMIT ){ ?>
                <a id="row_modal_1" href="#" onclick="ShowFreeUserLimitMessage('Salesperson')" class="open-AddSales open-AddDialog double_btn greenbtn" data-id="Add" data-toggle="modal" data-target="#myModal_Add">Add </a>
                <?php }else{ ?>
                <a id="row_modal_1" href="#" class="open-AddSales open-AddDialog double_btn greenbtn" data-id="Salesperson" data-toggle="modal" data-target="#myModal_AddSalesRep"> Add </a>
                <?php } ?>
              </div>
              <?php include 'quickadd.php'; ?>
              <!---- Browse Sales Rep ------>
              <div class="modal fade" id="myModal_1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
                      <h4 id="myModalLabel" class="modal-title">Browse Sales Rep</h4>
                    </div>
                    <div class="modal-body">
                      <div class="row">
                        <div class="form-group" >
                          <label>Sales Rep </label>
                          <select class="form-control" name="sales_person_popup" id="sales_person_popup">
                            <?php 
										if(!empty($salesperson)){
											foreach($salesperson as $key => $saleperson){	$selected = '';
											if($this->input->post('sales_person_popup') == $saleperson['PersonID'] ){
												$selected = 'selected="selected"';
											}					
										echo '<option value="'.$saleperson['PersonID'].'" '.$selected.'>'.$saleperson['SalePersonName'].'</option>';
										}
										}?>
                          </select>
                          <div class="help-block with-errors"></div>
                        </div>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <input class="btn redbtn mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
                      <input class="btn greenbtn mrg_btn_top" type="button" value="Save" id="QuickAddSave">
                    </div>
                  </div>
                </div>
              </div>
              <!--ends Browse Sale Rep Form--> 
              
              <!-- Add Sales Rep -->
              <div class="modal fade" id="myModal_AddSalesRep" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
                      <h4 id="myModalLabel" class="modal-title">Add -Salesperson</h4>
                    </div>
                    <div class="modal-body">
                      <div class="row">
                        <div class="form-group">
                          <label>First Name <span class="color-red">*</span> </label>
                          <input type="text" class="form-control" id="FirstName" placeholder="First Name" >
                          <div class="help-block with-errors"></div>
                        </div>
                        <div class="form-group">
                          <label>Last Name<span class="color-red">*</span></label>
                          <input type="text" class="form-control" id="LastName"  placeholder="Last Name" >
                          <div class="help-block with-errors"></div>
                        </div>
                        <div class="form-group">
                          <label>Email Address</label>
                          <input type="type" class="form-control" id="EmailAddress" placeholder="Email Address" >
                          <div class="help-block with-errors"></div>
                        </div>
                      </div>
                      <input type="hidden" id="addtype" name="addtype" value="">
                    </div>
                    <div class="modal-footer">
                      <input class="btn redbtn mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
                      <input class="btn greenbtn mrg_btn_top" type="button" value="Save" id="QuickAddSales">
                    </div>
                  </div>
                </div>
              </div>
              <!-- ends Add Sale Rep Form -->
              <?php 
			  
			  if($pageFrom==COMPANY_ROLE_SUBCONTRACTOR || $pageFrom == ROLE_VENDOR || $pageFrom == ROLE_MISCELLANEOUS){  ?>
			  <div class="slider_content_row">
			   
				<div class="slider_txtfield">
				   <label class="control-label">Expense Category:<span class="text-danger">*</span></label>
				  <select name="Account_id" class="form-control  select_dropdown  other_roles_drop">
					<option value="">Select</option>
					<?php foreach($expense_cat as $expense_key=>$expenseval){  ?>
					<option value="<?php echo $expenseval['EntityID'] ?>" <?php if($paymentData[0]['CategoryID']==$expenseval['EntityID']) { echo "selected" ;} ?> ><?php echo $expenseval['Name'] ?></option>
					<?php } ?>
				  </select>
				</div>
			  </div>
			  <?php } ?>
              <?php } elseif($paymentData[0]['CompanyRoleID']==COMPANY_ROLE_MANAGER){ ?>
          
                <div class="slider_txtfield">
                  <label class="control-label">Manager:<span class="text-danger">*</span></label>
                  <select class="form-control" name="recipient" id="recipient">
                    <option>Please select</option>
                    <?php 
if(!empty($manager)){
foreach($manager as $key => $value){
$selectedValue = '';
if($value['PersonID']==$paymentData[0]['paymentPersonID'] ) {
$selectedValue = 'selected="selected"';
}
echo '<option value="'.$value['PersonID'].'" '.$selectedValue.' >'.$value['ManagerName'].'</option>';
}

}?>
                  </select>
                  <?php echo form_error('recipient','<p class="error">','</p>');?> </div>
           
              <?php }elseif($paymentData[0]['CompanyRoleID']==COMPANY_ROLE_SUBCONTRACTOR){ ?>
              <div class="slider_content_row">
				<div class="slider_txtfield">
                <label class="control-label">Sub Contractor:<span class="text-danger">*</span></label>
                <select class="form-control" name="recipient" id="recipient">
                  <option>Please select</option>
                  <?php 
if(!empty($subcontractor)){
foreach($subcontractor as $key => $value){
$selectedValue = '';
if($value['PersonID']==$paymentData[0]['paymentPersonID'] ) {
$selectedValue = 'selected="selected"';
}
echo '<option value="'.$value['PersonID'].'" '.$selectedValue.' >'.$value['SubcontractorName'].'</option>';
}
}
?>
                </select>
                <?php echo form_error('recipient','<p class="error">','</p>');?> 
			</div>
			</div>
              
              <!-- Add Labor/SubContractor -->
              <div class="modal fade" id="myModal_AddSubContractor" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
                      <h4 id="myModalLabel" class="modal-title">Add Labor/Subscontractor</h4>
                    </div>
                    <div class="modal-body">
                      <div class="row">
                        <div class="form-group">
                          <label>First Name <span class="color-red">*</span> </label>
                          <input type="text" class="form-control" id="FirstName" placeholder="First Name" >
                          <div class="help-block with-errors"></div>
                        </div>
                        <div class="form-group">
                          <label>Last Name<span class="color-red">*</span></label>
                          <input type="text" class="form-control" id="LastName"  placeholder="Last Name" >
                          <div class="help-block with-errors"></div>
                        </div>
                        <div class="form-group">
                          <label>Email Address</label>
                          <input type="type" class="form-control" id="EmailAddress" placeholder="Email Address" >
                          <div class="help-block with-errors"></div>
                        </div>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <input class="btn redbtn mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
                      <input class="btn greenbtn mrg_btn_top" type="button" value="Save" id="QuickAddSubContractor">
                    </div>
                  </div>
                </div>
              </div>
              
			  <?php }elseif($paymentData[0]['CompanyRoleID']==COMPANY_ROLE_INSURANCEADJUSTER){ ?>
              <div class="slider_content_row" >
                <div class="slider_txtfield">
                  <label class="col-md-20 col-md-offset-10">Insurance Adjuster:<span class="text-danger">*</span></label>
                  <div class=" col-md-40" >
                    <select class="form-control" name="recipient" id="recipient">
                      <option>Please select</option>
                      <?php 											
if(!empty($insurenceadjuster)){													
foreach($insurenceadjuster as $key => $value){
$selectedValue = '';								
if($value['PersonID']==$paymentData[0]['paymentPersonID'] ) {
$selectedValue = 'selected="selected"';
}													
echo '<option value="'.$value['PersonID'].'" '.$selectedValue.' >'.$value['InsuranceAdjusterName'].'</option>';
}											
}										
?>
                    </select>
                  </div>
                  <?php echo form_error('recipient','<p class="error">','</p>');?> </div>
              </div>
              <?php }elseif($paymentData[0]['paymentVendorID']){ ?>
              <div class="slider_content_row" >
                <div class="slider_txtfield">
                  <label class="control-label">Vendor:<span class="text-danger">*</span></label>
                  <select class="form-control" name="recipient" id="recipient">
                    <option>Please select</option>
                    <?php 
if(!empty($vendor)){
foreach($vendor as $key => $value){
$selectedValue = '';
if($value['VendorID']==$paymentData[0]['paymentVendorID']) {
$selectedValue = 'selected="selected"';

}
echo '<option value="'.$value['VendorID'].'" '.$selectedValue.'>'.$value['Name'].'</option>';
}

}						
?>
                  </select>
                  <?php echo form_error('recipient','<p class="error">','</p>');?> </div>
              </div>
              
              <!-- Add Vendor -->
              <div class="modal fade" id="myModal_Addvendor" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
                      <h4 id="myModalLabel" class="modal-title">Add-Vendor</h4>
                    </div>
                    <div class="modal-body">
                      <div class="row">
                        <div class="form-group">
                          <label>Name <span class="color-red">*</span> </label>
                          <input type="text" class="form-control" id="VendorName" placeholder="Vendor Name" >
                          <div class="help-block with-errors error" id="vendor_name_error" ></div>
                        </div>
                        <div class="form-group">
                          <label>Email Address</label>
                          <input type="type" class="form-control" id="EmailAddress" placeholder="Email Address" >
                          <div class="help-block with-errors"></div>
                        </div>
                        <input type="hidden" id="VendorRole" name="VendorRole" value="1">
                      </div>
                      <input type="hidden" id="addtype" name="addtype" value="">
                    </div>
                    <div class="modal-footer">
                      <input class="btn btn-success mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
                      <input class="btn btn-success mrg_btn_top" type="button" value="Save" id="QuickAddVendor">
                    </div>
                  </div>
                </div>
              </div>
              <!-- ends Add Vendor Form --> 
              <!-- Free User Add Limit -->
              <div class="modal fade" id="myModal_Add" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"> </div>
              
			  <?php }elseif($paymentData[0]['paymentMiscellaneousID']!=""){ ?>
              <div class="slider_content_row" >
                <div class="slider_txtfield">
                  <label class="control-label">Miscellaneous or Vendor:<span class="text-danger">*</span></label>
                  <style>
.ui-autocomplete {
z-index: 2150000000 !important;
}
</style>
                  <input type="text" class="form-control entity_name" name="recipient" id="recipient" value="<?php echo $paymentData[0]['miscellaneousName'];?>">
                  <input type="hidden" class="form-control" name="entity_id" id="entity_id" value="<?php echo $paymentData[0]['EntityID']?>">
                  <input type="hidden" class="form-control" name="paymentMiscellaneousID" id="paymentMiscellaneousID" value="<?php echo $paymentData[0]['paymentMiscellaneousID']?>">
                  
				  <?php echo form_error('recipient','<p class="error">','</p>');?> </div>
              </div>
              <?php }else { ?>
              <?php } ?>
            </div>
            <div class="slider_content_row">
              
              <div class="slider_txtfield">
				<label>Note:</label>
                <textarea class="form-control resizeNone" name="note" id="note"><?php echo $paymentData[0]['Note'] ?></textarea>
              </div>
            </div>
          
          
          <!--End first col--> 
          <!--second col-->
          
          <?php include 'owner-view.php';?>
          
          <!--End Second col-->
          
          
          <?php  if($pageFrom == ROLE_MISCELLANEOUS){ ?>
          <div id="recipitent_div" class="slider_content_row">
            <div class="slider_txtfield">
              <label class="control-label">Recipient:<span class="text-danger">*</span></label>
              <!--<input type="text" class="form-control entity_name" name="recipient" id="recipient" placeholder="Select recipient" data-parsley-required data-parsley-error-message="Recipient field is required">--> 
              <!--<input type="hidden" class="form-control" name="entity_id" id="entity_id" value=''>-->
              <select name='recipient' class='form-control  select_dropdown'>
                <option value=''>Select Recipitent</option>
                <?php foreach($recipitent_list as $res){
					   ?>
                <option value='<?php echo $res['Name'].','.$res['EntityID'] ?>' <?php if($res['EntityID']==$paymentData[0]['EntityID']){ echo "selected" ;} ?>><?php echo $res['Name'] ?></option>
                <?php  } ?>
              </select>
            </div>
          </div>
          <?php } ?>
          <div class="slider_content_row">
		    <input type="hidden" name="paramvalue" id="paramvalue" value="<?php echo $_GET["param"];?>">
            <button class="double_btn greenbtn" type="submit">Update Payment</button>
            <button class="double_btn redbtn" type="button" >Cancel</button>
          </div>
		  
		 <div class="slider_content_row">
            <button class="single_btn greenbtn" type="submit">Save and Add another Payment</button>
            
          </div>
		  
        </form>
      
		
		</div>
		
		<?php */ ?>
		
		
		
	  </div>
	  </div>
	  
	  
    </div>
    <div class="container text-center"><h4><strong>Split Check</strong></h4></div>
	
	<div class="">
      <div class="col-md-100 col-md-offset-0">
	  <table width="100%" cellspacing="0" cellpadding="0" id="laborpayment" class="common_table">
      <thead class="modified_head">
        <tr class="header">
          <th class="col-md-20">Date</th>
          <th class="col-md-20">Check </th>
          <th class="col-md-30">Paid to </th>
          <th >Notes</th>
          <th >Amount</th>
        </tr>
	  
		</thead>
      <tbody id="laborPaymentBody"><tr>
		<?php 
		//pr($splitpaymentlist);
		if($splitpaymentlist){
		foreach($splitpaymentlist as $splitdata){
		?>
		<tr>
		  <td class="col-md-20"><?php echo date('m/d/Y',strtotime($splitdata["Date"]));?></td>
          <td class="col-md-20"><?php echo $splitdata["CheckNum"];?> </td>
          <td class="col-md-30"><?php echo $splitdata["Ename"]  ;?></td>
          <td ><?php echo $splitdata["Note"];?></td>
          <td >$<?php echo $splitdata["Amount"];?></td>
		</tr>
		<?php } }?>
	  </tbody>
	 </table>
		
	</div>
	
  </div>
</div>
<script>
	function getEmpType(empid){
  			$.ajax({
		type: "POST",
		url:  "<?php echo site_url('jobpayment/getRecipient/');?>/"+empid,
		data: {emptype : empid},
		/* dataType: "json", */		
		success: function(resp){
		$('#People_div').html(resp);
		$('#People_div_2').html(resp);
		$('#People_div_3').html(resp);
		
		}
		 });  }
		 </script> 
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/docs/js/bootstrap-3.3.2.min.js"></script>
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/dist/css/bootstrap-multiselect.css" type="text/css">
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/dist/js/bootstrap-multiselect.js"></script> 
<script type="text/javascript">

$(document).ready(function (){	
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
	/*$('#sales_person_popup').multiselect({
							nonSelectedText: 'Un-Assigned'
						});*/
  
	$('#QuickAddSave').click( function() {   
		var selectedSalesPersonText = $( "#sales_person_popup option:selected" ).text();
		var selectedSalesPersonValue = $( "#sales_person_popup option:selected" ).val();
			
		$("#sales_person").val(selectedSalesPersonText);
		$("#recipient").val(selectedSalesPersonValue);
			$('#myModal_1').modal('hide');
      	
		});
		
  });

	</script> 
	
	
	
<div id="myModal_allchecknum_Option" class="modal fade " role="dialog">
  <div class="modal-dialog modal-lg">
    <!-- Modal content-->
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">All CheckNum</h4>
      </div>
      <div class="modal-body">
	  <p id="mail_success_msg" class="success_jc_msg"></p>
        <p>
		
		<div class="col-md-100 col-md-offset-0">
	 
	  
   <?php 
		//pr($splitpaymentlist);
		if($splitCheckNumAllList){
		foreach($splitCheckNumAllList as $splitdataArr){
		$amounttot = '';
		if($splitdataArr){
		foreach($splitdataArr as $splitdata){
		$amounttot +=$splitdata["Amount"];
		}
		}
		
		?> 
	<table width="100%" cellspacing="0" cellpadding="0" id="laborpayment" class="common_table tbl-accordion-nested">
      <thead class="modified_head ">
        <tr>
          <th class="col-md-20">Date</th>
          <th class="col-md-20">Check <?php echo $splitdataArr[0]["CheckNum"];?></th>
         
          <th >Notes</th>
          <th ><?php echo ($amounttot!='')?'$'.number_format($amounttot,2):'Amount';?> </th>
          <th >Option</th>
        </tr>
		</thead>
      <tbody id="laborPaymentBody">
		<?php  //<th class="col-md-30">Paid to </th>
		//pr($splitpaymentlist);
		if($splitdataArr){
		foreach($splitdataArr as $splitdata){
		 /* <td class="col-md-30"><?php echo $splitdata["Ename"]  ;?></td> */
		?>
		
		<tr>
		  <td class="col-md-20"><?php echo date('m/d/Y',strtotime($splitdata["Date"]));?></td>
          <td class="col-md-20"><?php echo $splitdata["CheckNum"];?> </td>
         
          <td ><?php echo $splitdata["Note"];?></td>
          <td >$<?php echo $splitdata["Amount"];?></td>
		  <td style="width:18%"><a onclick="editClientPayment('<?php echo site_url();?>jobpayment/edit/<?php echo $splitdata["PaymentID"];?>?from=viewjob&param=<?php echo $_GET['param'];?>','Client','jobViewClientPayment','<?php echo $splitdata["PaymentID"];?>',this)" href="javascript:void(0);" title="Edit payment" class="editAction"><span class="fa fa-edit table_ico yellow_ico"></span></a>
		  <a onclick="deleteSlidePayment(this,'<?php echo site_url();?>jobpayment/delete_spilit_payment/<?php echo $splitdata["PaymentID"];?>?from=viewjob&param=<?php echo $_GET['param'];?>')" class="deleteAction" title="Delete payment" href="javascript:void(0);"><span class="fa fa-close table_ico red_ico"></span></a>
		  <a onclick="deleteSlidePayment(this,'<?php echo site_url();?>jobpayment/delete_spilit_payment/<?php echo $splitdata["PaymentID"];?>?from=viewjob&param=<?php echo $_GET['param'];?>&paymentalso=yes')" class="deleteAction" title="Delete payment" href="javascript:void(0);"><span class="fa fa-close table_ico red_ico"></span></a>
		  </td>
		</tr>
		<?php } }else{
		echo '<tr><td colspan="6">No Record(s) found</td></tr>';
		}?>
	  </tbody> </table>
	  <?php } }?>
	
		
	</div>
		
		
		
      </div>
      <div class="modal-footer">
        <button type="button" class="btn redbtn" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
