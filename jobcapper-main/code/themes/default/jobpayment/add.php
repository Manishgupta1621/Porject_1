<?php include 'paymentJS.php'; 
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
   	$(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});
   	$(".curMask").maskMoney({thousands:'', decimal:'.', allowZero:true, prefix: ' $'});
   	$("#statustxt").val('');	
   });
</script>
<div id="add_venderpage">
   <div class="maintopbg paymentbg1">
      <div class="zspacer mobile"></div>
      <div class="ztitlesep bgblue col-md-31">
         <h2><?php echo $title; ?></h2>
      </div>
      <div class="clear invis"></div>
  </div>
  <div class="container">
      <div class="col-md-100">
         <?php
            /* // echo validation_errors('<p class="error">'); */
            /* echo '<p class="succeess">' .$this->session->flashdata('success_msg').'</p>'; */
            ?>
         <form name="addpayment" id="addpayment" method="post" action="<?php echo  $actionUrl  ?>" data-parsley-validate>
            <div class="row">
               <h3 class="title">Payment Details</h3>
               <div class="col-md-100">
                 <!--first col-->
                  <div class="col-md-45">
                     <div class="top-margin clearfix">
                        <label class="col-md-20 col-md-offset-10">Job:<span class="text-danger">*</span></label>
                        <div class=" col-md-40">
                           <select class="form-control" name="jobtype" id="jobtype">
                              <!--<option value=""></option>-->
                              <?php foreach($job as $jobs){ ?>
                              <option value="<?php echo $jobs['JobBaseID'];?>"<?php if(@$_POST['jobtype'] == $jobs['JobBaseID'] || $job_id==$jobs['JobBaseID']){ echo 'selected';} ?>><?php echo $jobs['Name'];?></option>
                              <?php } ?>
                           </select>
                           <?php echo form_error('jobtype','<p class="error">','</p>');?>
                        </div>
                     </div>
                     <div class="top-margin clearfix">
                       <label class="col-md-20 col-md-offset-10">Date:<span class="text-danger">*</span></label>
                        <div class=" col-md-40">
                           <input type="text" class="form-control" name="payment_date" id="payment_date_add"  value="<?php echo $this->input->get('payment_date');?>"><?php echo form_error('job_date','<p class="error">','</p>');?>
                        </div>
                     </div>
                     <div class="top-margin clearfix">
                        <label class="col-md-20 col-md-offset-10">Amount:<span class="text-danger">*</span></label>


                        <div class=" col-md-40"><input type="text" name="amount" id="amount"  maxlength="15" class="form-control curMask" value="<?php if($this->input->post('amount')) { echo $this->input->post('amount');} else { echo ' $0.00'; }  ?>"><?php echo form_error('amount','<p class="error">','</p>');?></div>
                     </div>
                     <div class="top-margin clearfix">
									<label class="col-md-20 col-md-offset-10">Return Amount:<span class="text-danger">*</span></label>
									<div class=" col-md-40"><input type="checkbox" name="return_amount" ></div>
								</div>		
<?php include 'payment_type.php';?>								

                  </div>
                  <!--end first col-->
                  <!--second col-->
                  <div class="col-md-55">
                     <div class="top-margin clearfix">
                        <label class="col-md-20 col-md-offset-10">Direction:<span class="text-danger">*</span></label>
                        <div class=" col-md-40">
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
                           <?php echo form_error('direction','<p class="error">','</p>');?>
                        </div>
                     </div>
                     <div class="top-margin clearfix">
                        <label class="col-md-20 col-md-offset-10">Recipient Type:<span class="text-danger">*</span></label>
                        <div class=" col-md-40">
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
                        </div>
                        <?php echo form_error('recipient_type','<p class="error">','</p>');?>
                     </div>
                     <div id="People_div">
                        <div class="top-margin clearfix" >
                           <label class="col-md-20 col-md-offset-10">Vendor:<span class="text-danger">*</span></label>
                           <div class=" col-md-40" >
                              <select class="form-control" name="recipient" id="recipient">
                                <!--<option value=""></option>-->
                              </select>
                              <?php echo form_error('recipient','<p class="error">','</p>');?>
                           </div>
                        </div>
                     </div>
                     <div class="top-margin clearfix">
                        <label class="col-md-20 col-md-offset-10">Note:</label>
                        <div class=" col-md-40"><textarea class="form-control" name="note" id="note"><?php echo @$_POST['note'] ?></textarea></div>
                     </div>
                  </div>
                  <!--end second col-->
               </div>
            </div>
            <div class="clear rowsep"></div>
            <hr>
            <div class="row">
               <div class="col-lg-78 text-center col-sm-offset-3">
				  <input type="hidden" name="paramvalue" id="paramvalue" value="<?php echo $_GET["param"];?>">
                  <button class="btn btn-action smallbtn redbtn" type="submit">Add Payment</button>
                  <button class="btn btn-action smallbtn marleft blackbtn" type="button" onclick="window.location.href='<?php echo base_url();?>payments/index'">Cancel</button>
               </div>
            </div>
         </form>
      </div>
      <!--Search Vendor END/-->
   </div>
   <div class="container text-center">
   </div>
</div>


<script>
   function getEmpType(empid){    
   $.ajax({   
   type: "POST",
   	url:  "<?php echo site_url('payments/getRecipient/');?>/"+empid,  
 	data: {emptype : empid},  
 	success: function(resp){	
	$('#People_div').html(resp);   
	}   	
	});
    }
</script>
