<?php    include 'paymentJS.php'; 
   $pageFrom = $this->input->get('param');
   $actionUrl = site_url('add-payment/'.$job_id);
   if(isset($pageFrom) && $pageFrom!="") { 
   	if($pageFrom==5) { ?>
<script type="text/javascript">	
   $(function() { 
   validateDirection('Received');
   });	
</script>
<?php
	   $_POST['direction'] = 'Received';
	   $_POST['recipient_type'] = $pageFrom;
   }else {
   
	   $_POST['direction'] = 'Paid'; 
	   $_POST['recipient_type'] = $pageFrom;
   }
   
   $actionUrl = site_url('add-payment/'.$job_id.'?param='.$pageFrom);  
   ?>
<script type="text/javascript">	
   $(function() {
   getEmpType(<?php echo $_POST['recipient_type'];?>);
   });	
</script>
<?php }else {	
   if(isset($_POST['recipient_type']) && $_POST['recipient_type']!="") { ?>
<script type="text/javascript">	
   $(function() {
   getEmpType(<?php echo $_POST['recipient_type'];?>);
   });	
</script>
<?php 	}else { ?>
<script type="text/javascript">	
   $(function() {
   getEmpType(1);
   });	
</script>
<?php   }  } ?>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>
<script type="text/javascript">
   $(function(){
   	$(".perMask").maskMoney({thousands:',', decimal:'.', allowZero:true, suffix: ' %'});
   	$(".curMask").maskMoney({thousands:',', decimal:'.', allowZero:true, prefix: ' $'});
   	$("#statustxt").val('');	
   });
</script>

<div id="add_venderpage">
  <div class="container">
    <div class="col-md-100 col-md-offset-0  col-sm-offset-2">
      <?php
            /* // echo validation_errors('<p class="error">'); */
            /* echo '<p class="succeess">' .$this->session->flashdata('success_msg').'</p>'; */




            ?>
      <form name="addpayment" id="addpayment" method="post" action="<?php echo  $actionUrl  ?>">
        <div class="row">
          <div class="heading-type-main">
            <h3 class="title"><?php echo $title; ?></h3>
          </div>
          <div class="col-md-100"> 
            <!--first col-->
            
            <div class="form-group col-md-20">
              <label class="control-label">Payment Category:<span class="text-danger">*</span></label>
              <select class="form-control" name="payment_category" id="payment_category">
                <!--<option value=""></option>-->
                <?php foreach($PaymentCategories as $payment_category){ ?>
                <option value="<?php echo $payment_category['ID'];?>"<?php if($this->input->post('payment_category') == $payment_category['ID']){ echo 'selected';} ?>><?php echo $payment_category['Number']."-".$payment_category['Category'];?></option>
                <?php } ?>
              </select>
              <?php echo form_error('payment_category','<p class="error">','</p>');?>
              <?php /*  <select class="form-control" name="jobtype" id="jobtype">
                              <!--<option value=""></option>-->
                              <?php foreach($job as $jobs){ ?>
                              <option value="<?php echo $jobs['JobBaseID'];?>"<?php if(@$_POST['jobtype'] == $jobs['JobBaseID'] || $job_id==$jobs['JobBaseID']){ echo 'selected';} ?>><?php echo $jobs['JobNumber'];?></option>
                              <?php } ?>
                           </select>
                           <?php echo form_error('jobtype','<p class="error">','</p>');?>*/?>
            </div>
            <div class="form-group col-md-20">
              <label class="control-label">Date:<span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="payment_date" id="payment_date_add"  value="<?php echo $this->input->get('payment_date');?>">
              <?php echo form_error('job_date','<p class="error">','</p>');?> </div>
            <div class="form-group col-md-20">
              <label class="control-label">Amount:<span class="text-danger">*</span></label>
              <input type="text" name="amount" id="amount"  maxlength="15" class="form-control curMask" value="<?php if($this->input->post('amount')) { echo $this->input->post('amount');} else { echo ' $0.00'; }  ?>">
              <?php echo form_error('amount','<p class="error">','</p>');?> </div>
            <div class="form-group col-md-20">
              <label class="control-label">Return Amount:<span class="text-danger">*</span></label>
              <span class="textSpanereturn">
              <input type="checkbox" name="return_amount" >
              (Check if this is a return or refund)</span> </div>
            <?php include 'payment_type.php';?>
            
            <!--end first col--> 
            <!--second col-->
            
            <div class="form-group col-md-20">
              <label class="control-label">Direction:<span class="text-danger">*</span></label>
              <select class="form-control" name="direction" id="direction"  onchange="validateDirection(this.value)">
                <!--<option value=""></option>-->
                <?php 
                                 $DirectionType = $this->config->item('DirectionType');
                                 
                                 foreach($DirectionType as $key=>$value) { 
                                 
                                  $selectedDirectionType = '';
                                 
                                  if(isset($_POST['direction']) && $_POST['direction']!="" && $_POST['direction']==$key) {
                                 
                                      $selectedDirectionType = 'selected="selected"';
                                  }
                                  echo '<option value="'.$key.'" '.$selectedDirectionType.'>'.$value.'</option>';
                                 
                                 }
                                 ?>
              </select>
              <?php echo form_error('direction','<p class="error">','</p>');?> </div>
            <?php /* <div class="form-group col-md-20">
                        <label class="control-label">Recipient Type:<span class="text-danger">*</span></label>
                       
                           <select class="form-control"  name="recipient_type" id="recipient_type" onchange="getEmpType(this.value);">
                              <!--<option value=""></option>-->
							  
							  
                              <?php 
								   foreach($CompanyRole as $companyRole) { 
								   if($companyRole['ID']!=COMPANY_ROLE_OWNER && $companyRole['ID']!=COMPANY_ROLE_PAID_USER ) {
										 $selectedPeopleType = '';
										 if(isset($_POST['recipient_type']) && $_POST['recipient_type']!="" && $_POST['recipient_type']==$companyRole['ID']) {
											 $selectedPeopleType = 'selected="selected"';
										 }
										 echo '<option value="'.$companyRole['ID'].'" '.$selectedPeopleType.'>'.$companyRole['Name'].'</option>';
								   } }
									 
								 
								 
                              
								  
								  $selectedVendor = '';                                 
                                 $selectedMiscellaneous = '';                                 
                                  if(isset($_POST['recipient_type']) && $_POST['recipient_type']!="" && $_POST['recipient_type']==ROLE_VENDOR) {                                 
                                      $selectedVendor = 'selected="selected"';                                 
                                  }
                                 
                                  if(isset($_POST['recipient_type']) && $_POST['recipient_type']!="" && $_POST['recipient_type']==ROLE_MISCELLANEOUS) {
                                  $selectedMiscellaneous = 'selected="selected"';
                                 
                                  }
                                 
                                 ?>
                              <option value="<?php echo ROLE_VENDOR?>" <?php echo $selectedVendor;?>>Vendor</option>
							  <option value="<?php echo ROLE_MISCELLANEOUS?>" <?php echo $selectedMiscellaneous;?>>Miscellaneous </option>
                           </select>
                      
                        <?php echo form_error('recipient_type','<p class="error">','</p>');?>
                     </div>
                     <div id="People_div">
                        <div class="form-group col-md-20">
                           <label class="control-label">Vendor:<span class="text-danger">*</span></label>
                         
                              <select class="form-control" name="recipient" id="recipient">
                                 <!--<option value=""></option>-->
                              </select>
                              <?php echo form_error('recipient','<p class="error">','</p>');?>
                           
                        </div>
                     </div>*/?>
            <div class="form-group col-md-40">
              <label class="control-label">Note:</label>
              <textarea class="form-control resizeNone" name="note" id="note"><?php echo @$_POST['note'] ?></textarea>
            </div>
            
            <!--end second col--> 
          </div>
        </div>
        <div class="clear rowsep"></div>
        <hr>
        <div class="row">
          <div class="col-lg-100 text-center">
            <button class="btn btn-action smallbtn redbtn" type="submit">Save Payment</button>
            <button class="btn btn-action smallbtn marleft blackbtn" type="button" onclick="window.location.href='<?php echo base_url();?>payments/index'">Cancel</button>
          </div>
        </div>
      </form>
    </div>
    <!--Search Vendor END/--> 
  </div>
  <div class="container text-center"> </div>
</div>
<script>
   function getEmpType(empid){    			$.ajax({   	type: "POST",
   	url:  "<?php echo site_url('payments/getRecipient/');?>/"+empid,   	data: {emptype : empid},   	success: function(resp){		$('#People_div').html(resp);   	}   	  });
    }
</script>