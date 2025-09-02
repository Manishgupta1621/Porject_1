<?php  include 'paymentJS.php';

//pr($JobRecord);die;
$pageFrom = $this->input->get('param');
$actionUrl = site_url('jobpayment/add/'.$job_id);
if(isset($pageFrom) && $pageFrom!="") {
	if($pageFrom==ROLE_CLIENT) { ?>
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
	$actionUrl = site_url('jobpayment/add/'.$job_id.'?param='.$pageFrom);
 }?>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>
<script type="text/javascript">
	
	 $(function(){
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
<?php  


?>

<div id="add_venderpage">
  <div class="container">
    <div class="container">
      <div class="col-md-100">
        <div class="panel panel-default">
          <div class="">
            <div class="viewJobTopHeader ">
              <div class="heading-type-main">
                <h3 class="title"><?php echo $title;?></h3>
              </div>
			
              <div class="groupSection-1">
                <h3><a href="<?php echo site_url('view-client/'.$infoJobRecord[0]['ClientID']);?>">Client</a></h3>
                <div class="detls-grp">
                  <div class="form-group">
                    <div class="view-job-information-person-info dropdown">
                      <?php /*<div  class="dropdown-toggle  viewjob-person-heading " data-toggle="dropdown"> <?php if($infoJobRecord[0]['ClientName']){ echo $infoJobRecord[0]['ClientName']."<br>"; } else {   echo 'na<br>';     }?></div>*/?>
                      <div class="col-md-100">
                        <div class="user_detail_top">
                          <div class="user_detail_pic"> <img src="<?php echo base_url();?>/themes/default/assets/images/user_img.jpg" > </div>
                          <div class="user_details"> <a href="<?php echo site_url('view-client/'.$infoJobRecord[0]['ClientID']);?>" target="_blank"><?php echo $infoJobRecord[0]['ClientName'];?></a>
                            <?php if($infoJobRecord[0]['ClientEmail']){ ?>
                            <p><a href="mailto:<?php echo $infoJobRecord[0]['ClientEmail'];?>" style="text-decoration:underline;">
                              <?php  echo $infoJobRecord[0]['ClientEmail']."<br>";?>
                              </a></p>
                            <?php } 
				$clientPhones = getClientAllPhoneNumbers($infoJobRecord[0]['ClientID']);?>
                            <span>
                            <?php 
					 if(isset($clientPhones) ) {
					  foreach($clientPhones as $phone){
						  	echo '<p>'.$phone['AreaCode']."-".$phone['Number'] ."(".$phone['PhoneType'].")</p>";
					  }     
					 } 
					 
				?>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="groupSection-1">
                <h3><a href="#<?php //echo site_url('view-people/'.$JobRecord[0]['SalePersonID']);?>">Sales Rep.</a></h3>
                <div class="detls-grp">
                  <div class="form-group">
                    <?php 
			foreach($getAssignedPerson as $assign) {
			if($assign['RoleID']== COMPANY_ROLE_SALEPERSON ) { ?>
                    <div class="view-job-information-person-info dropdown">
                      <?php /*<div  class="dropdown-toggle  viewjob-person-heading " data-toggle="dropdown"><?php
					 if($assign['PersonName']){      
					  echo $assign['PersonName'];     
					 } else {     
					  echo 'NA	<br>';     
					 }     
					 ?> </div>*/ ?>
                      <div class="col-md-100">
                        <div class="user_detail_top">
                          <div class="user_detail_pic"> <img src="<?php echo base_url();?>/themes/default/assets/images/user_img.jpg" > </div>
                          <div class="user_details"> <a href="<?php echo site_url('view-people/'.$assign['PersonID']);?>" target="_blank"><?php echo $assign['PersonName'];?></a>
                            <?php if($assign['PersonEmail']!="" && $assign['PersonEmail']!= NULL && $assign['PersonEmail']!= 'NULL') { ?>
                            <p><?php echo $assign['PersonEmail'];?></p>
                            <?php } ?>
                            <?php	$SalePersonPhones = getPersonPhoneNumbers($assign['PersonID']);								
								if(isset($SalePersonPhones) ) {
									foreach($SalePersonPhones as $phone){ 
										echo '<p>'.$phone['AreaCode']."-".$phone['Number'] ."(".$phone['PhoneType'].")</p>";
									}     
								} ?>
                          </div>
                        </div>
                      </div>
                    </div>
                    <?php }		} ?>
                  </div>
                </div>
              </div>
              <div class="groupSection-1">
                <h3><a href="<?php //echo site_url('view-people/'.$JobRecord[0]['AdjustorPersonID']);?>">Ins.info </a></h3>
                <div class="detls-grp">
                  <div class="form-group">
                    <?php foreach($getAssignedPerson as $assign) {
				if($assign['RoleID']== COMPANY_ROLE_INSURANCEADJUSTER ) { ?>
                    <div class="view-job-information-person-info dropdown">
                      <div class="col-md-100">
                        <div class="user_detail_top">
                          <div class="user_detail_pic"> <img src="<?php echo base_url();?>/themes/default/assets/images/user_img.jpg" > </div>
                          <div class="user_details"> <a href="#" target="_blank">
                            <?php
								 if($assign['InsuranceCompanyName']){      
								  echo $assign['InsuranceCompanyName'];     
								 } else {  echo 'NA	<br>';  }  ?>
                            </a>
                            <?php if($assign['InsuranceCompanyEmail']!="" && $assign['InsuranceCompanyEmail']!= NULL && $assign['InsuranceCompanyEmail']!= 'NULL') { ?>
                            <p><?php echo $assign['InsuranceCompanyEmail'];?></p>
                            <?php } ?>
                            <?php
							$InsuranceCompanyPhone = getInsuranceCompanyPhoneNumbers($assign['InsurenceAdjustorID']);
							if(isset($InsuranceCompanyPhone) ) {
								foreach($InsuranceCompanyPhone as $phone){
									echo '<p>'.$phone['AreaCode']."-".$phone['Number'] ."(".$phone['PhoneType'].")</p>";
							}     
							} 
							?>
                          </div>
                        </div>
                      </div>
                    </div>
                    <?php }		} ?>
                  </div>
                </div>
              </div>
              <div class="groupSection-1">
                <h3><a href="<?php //echo site_url('view-people/'.$JobRecord[0]['AdjustorPersonID']);?>">Adjustor</a></h3>
                <div class="detls-grp">
                  <div class="form-group">
                    <?php 
			foreach($getAssignedPerson as $assign) {
				if($assign['RoleID']== COMPANY_ROLE_INSURANCEADJUSTER ) { ?>
                    <div class="view-job-information-person-info dropdown">
                      <?php /*<div  class="dropdown-toggle  viewjob-person-heading " data-toggle="dropdown">
					<?php if($assign['PersonName']){ echo $assign['PersonName'];  } else {  echo 'NA	<br>';   } ?> </div>*/?>
                      <div class="col-md-100">
                        <div class="user_detail_top">
                          <div class="user_detail_pic"> <img src="<?php echo base_url();?>/themes/default/assets/images/user_img.jpg" > </div>
                          <div class="user_details"> <a href="<?php echo site_url('view-people/'.$assign['PersonID']);?>" target="_blank"><?php echo $assign['PersonName'];?></a>
                            <?php if($assign['PersonEmail']!="" && $assign['PersonEmail']!=NULL) { ?>
                            <p><?php echo $assign['PersonEmail'];?></p>
                            <?php } 
								$PersonPhones = getPersonPhoneNumbers($assign['PersonID']);								
								 if(isset($PersonPhones) ) {
								  foreach($PersonPhones as $phone){ 
									  echo '<p>'.$phone['AreaCode']."-".$phone['Number'] ."(".$phone['PhoneType'].")</p>";
								  }     
								 } 
					 				?>
                          </div>
                        </div>
                      </div>
                    </div>
                    <?php }			} ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
		    
			
			<!--<div id="" class="scrollable_tabs">
			  <ul class="rtabs rollable" role="tablist" >
				<li class="active"><a data-toggle="tab" href="#tabs-1">Payment</a></li>
				<li><a data-toggle="tab" href="#tabs-2">Split Check</a></li>
				<li><a data-toggle="tab" href="#tabs-3">Invoice</a></li>
			  </ul>
			</div>-->
			<div id="PrintJobsShow" class="modal fade " role="dialog">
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
		<select name="pdf_option_jobs" class="form-control" onchange="pdf_option_jobs(this.value)">
		    <option value="" selected="selected">Select Option</option>
			<option value="viewjobprint">Print</option>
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
          <form name="addpayment" id="addpayment" method="post" action="<?php echo  $actionUrl  ?>" data-parsley-validate>
            <!--<h3 class="title-sub-head">Payment Details</h3>-->
			
			  
			<div class="slider_content tab-content">
			<div id="tabs-1" class="tab-pane active">
			<input type="hidden" name="jobtype" value="<?php echo $job_id;?>" />
			<input type="hidden" name="direction" value="<?php echo $this->input->post('direction');?>"/>
			<input type="hidden" name="recipient_type" value="<?php echo $this->input->post('recipient_type');?>"/>
			
				
				<?php if($IsSalesRep==1 && check_privileges('view-rep-commission')==true) { ?>
            <div class="mobile_only_table mobile_accordian">
              <div class="table_head_parent">
                <div class="table_row">
                  <div class="table_head">Rep Comissions</div>
                  <div class="table_head">$</div>
                  <div class="table_head"><!--%--></div>
                </div>
              </div>
              <div class="table_data_parent">
                <div class="accordion">
                  <h3><span>Total Job Commission Earned</span></h3>
                  <div class="table_row">
                    <div class="table_data">Total Job Commission Earned:</div>
                    <div class="table_data">$<?php echo number_format($TotalRepCommission,2);?></div>
                    <div class="table_data"><a href="javascript:void(0)">Pay</a>
					<?php //echo number_format($TotalRepCommissionPercentage,2).'%';?> </div>
                  </div>
                </div>
                <div class="accordion">
                  <h3><span>Payments From Detail</span></h3>
                  <div class="table_row">
                    <div class="table_data">Payments From Detail:</div>
                    <div class="table_data">
                      <?php  echo '$'.number_format($CommissionPaid,2);?>
                    </div>
                    <div class="table_data"></div>
                  </div>
                </div>
                <div class="accordion">
                  <h3><span>Commission Balance</span></h3>
                  <div class="table_row">
                    <div class="table_data">Commission Balance:</div>
                    <div class="table_data">$<?php echo number_format($CommissionBalanceDueRep,2);?></div>
                    <div class="table_data">
                      <?php  
						if($CommissionBalanceDueRepPercentage > 0) {
							echo number_format($CommissionBalanceDueRepPercentage,2);
						} else { echo '0.00';} ?>
                      % </div>
                  </div>
                </div>
                <div class="accordion">
                  <h3><span>Draw Available</span></h3>
                  <div class="table_row">
                    <div class="table_data">Draw Available:</div>
                    <div class="table_data">$
                      <?php
						echo  number_format ($AvailableDrawAmount,2);?>
                    </div>
                    <div class="table_data">
                      <?php   echo number_format($AvailableDrawAmountnPercentage,2);?>
                      % </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="clear"></div>
            
            <table class="common_table desktop_table">
              <thead>
                <tr>
                  <th align="left">Rep Comissions</th>
                  <th align="left">$</th>
                  <th align="right" style="text-align:right"><!--%--></th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Total Job Commission Earned:</td>
                  <td align="left">$<?php echo number_format($TotalRepCommission,2);?></td>
                  <td align="right"><a class="btn-pay" href="javascript:void(0)">PAY</a> <?php //echo number_format($TotalRepCommissionPercentage,2).' %';?></td>
                </tr>
                <tr>
                  <td>Payments From Detail:</td>
                  <td align="left"><?php  echo '$'.number_format($CommissionPaid,2);?></td>
                  <td align="right"><a class="btn-pay" href="javascript:void(0)">PAY</a></td>
                </tr>
                <tr>
                  <td>Commission Balance:</td>
                  <td align="left">$<?php echo number_format($CommissionBalanceDueRep,2);?></td>
                  <td align="right"><?php  
					/* if($CommissionBalanceDueRepPercentage > 0) {
						echo number_format($CommissionBalanceDueRepPercentage,2);
					} else { echo '0.00';}
					echo ' %'; */
					?>
					<a  class="btn-pay" href="javascript:void(0)">PAY</a>
                    </td>
                </tr>
                <tr>
                  <td>Draw Available:</td>
                  <td align="left">$
                  <?php
					echo  number_format ($AvailableDrawAmount,2);?></td>
                  <td align="right">
				  <a class="btn-pay" href="javascript:void(0)">PAY</a>
				  <?php   
				  //echo number_format($AvailableDrawAmountnPercentage,2).' %';?>
                     </td>
                </tr>
              </tbody>
            </table>
            <div class="top-margin"></div>
            <?php 
						} ?>
				
				<div class="slider_content_row">
                
                <div class="row">
                
				<div class="col-md-60">
				<?php if($pageFrom==COMPANY_ROLE_SALEPERSON){ ?>
						<div class="row">
                        
                        <div class="col-md-30 cstm_offset2">
                        
                        <label>Sales Rep<span class="text-danger">*</span></label>
                        
                        </div>
                        
                        <div class="col-md-70">
                        
                        <div class="slider_txtfield">
								<?php /* ?><input type="text" name="sales_person" id="sales_person" class="form-control" value="<?php echo $this->input->post('sales_person');?>">
								<?php echo form_error('recipient','<p class="error">','</p>');?>
								<input type="hidden" name="recipient" id="recipient" value="<?php echo $this->input->post('recipient');?>"><?php */ ?>
								<select class="form-control select_dropdown" name="recipient" id="sales_person_popup">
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
								
								
							</div>
                        
                        </div>
						<!-- browse button for open recipient popup -->
						<div class="col-md-82 cstm_offset2"><a id="row_modal_1" href="#" class="open-AddDialog btn bluebtn btn-primary btn-xs pull-left" data-id="saleperson_data" data-toggle="modal" data-target="#myModal_1">Browse</a></div>
						<!-- 	-->	
					 </div>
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
									<select class="form-control select_dropdown" name="sales_person_popup" id="sales_person_popup">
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
					<?php }else if($pageFrom==ROLE_MISCELLANEOUS){ ?>
						<div id="recipitent_div" class="slider_content_row" style="clear:both;">
						  
						  <!--<input type="text" class="form-control entity_name" name="recipient" id="recipient" placeholder="Select recipient" data-parsley-required data-parsley-error-message="Recipient field is required">--> 
						  <!--<input type="hidden" class="form-control" name="entity_id" id="entity_id" value=''>-->
						  <div class="row">
                        <div class="col-md-30 cstm_offset2">
                        <label>Recipients<span class="text-danger">*</span></label>
                        </div>
                        <div class="col-md-70">
                        
						  <div class="slider_txtfield">
							
							<select id='recipient' name='recipient' class='form-control  select_dropdown' data-parsley-error-message="The Recipients field is required" data-parsley-required="true" >
							  <option value=''>Select Recipitent</option>
							  <?php sort($recipitent_list);
							  foreach($recipitent_list as $res){
								   ?>
							  <option value='<?php echo $res['Name'].','.$res['EntityID'] ?>' <?php if($res['EntityID']==$paymentData[0]['EntityID']){ echo "selected" ;} ?>><?php echo $res['Name'] ?></option>
							  <?php  } ?>
							</select>
						  </div>
						  </div>
						  </div>
						</div>
				<?php }else { ?>
					<div id="People_div" style="clear:both;"> </div>
				<?php } ?>
				
				</div>
				
				<?php /* ?><div class="slider_content_row slider_content_row_50">
					<label>amount<span class="text-danger">*</span></label>
					<div class="slider_txtfield">
						<input type="text" name="amount" id="amount"  maxlength="15" class="form-control curMask" value="<?php if($this->input->post('amount')) { echo $this->input->post('amount');}elseif(isset($DefaultSalePersonDrawAmount)){ echo '$'.$DefaultSalePersonDrawAmount;} else { echo ' $0.00'; }  ?>"/>
					</div>
					<?php 
					echo '<input type="checkbox" id="check_refund" name="check_refund" value="1"> &nbsp; <span class="redtext">Refund Payment</span>';
					?>
					<input type="hidden" id="exiting_balance" name="exiting_balance" value="<?php echo $DefaultSalePersonDrawAmount;?>">
				</div><?php */ ?>
				
				<div class="col-md-40">
                	
                    <div class="row">
                    
                    <div class="col-md-27 cstm_offset2">
                    
                    <label>Date<span class="text-danger">*</span></label>
                    
                    </div>
                    
                    <div class="col-md-73 datepicker_field">
                    <?php //pr($paymentData);
					//echo $paymentData[0]['Date'];
					if(isset($paymentData[0]['Date']) && $paymentData[0]['Date']!=''){
					?>
					<input type="hidden" name="save_payment_type" id="save_payment_type" value="edit" />
					<input type="hidden" name="payment_id" id="payment_id" value="<?php echo $payment_id;?>" />
					<?php } ?>
					
                    <div class="slider_txtfield ">
						<input type="text" class="form-control " name="payment_date" id="payment_date_add"  value="<?php echo (isset($paymentData[0]['Date']) && $paymentData[0]['Date']!='')?mdate($this->config->item('dateFormatString'),strtotime($paymentData[0]['Date'])):$this->input->get('payment_date');?>">
					</div>
                    
                    </div>
                    
                    </div>
					
				</div>
               
                
                </div>
                
				</div>
                
				<div class="slider_content_row">
				<?php //pr($infoJobRecord);?>
				
				<div class="modal fade" id="myModal_Browse_Jobs" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>		
				<table class="cstm_tbl2">
				<thead>
				<tr>
				<th>Action </th><th>Job </th><th>Category </th><th>Refund </th><th>Amount </th>
				</tr>
				</thead>
				<tbody>
				<tr>
				<td class="firstcolwidth"> <a href="javascript:void(0)" id="open_modal_popup" class="open_modal_popup colorblack" onclick="getJobs()">Browse</a> 
				<a class="table_ico fa fa-search green_ico" href="<?php echo site_url('view-job/'.$infoJobRecord[0]['JobBaseID']);?>" ></a>   </td>
				<td> <?php echo $infoJobRecord[0]['JobPreset'].'-'.$infoJobRecord[0]['JobNumber'].' '.$infoJobRecord[0]['ClientName'];?></td>
				<td> 
				
				
<?php if($pageFrom==COMPANY_ROLE_SUBCONTRACTOR || $pageFrom == ROLE_VENDOR || $pageFrom == ROLE_MISCELLANEOUS || $pageFrom==COMPANY_ROLE_SALEPERSON || $pageFrom==COMPANY_ROLE_MANAGER){  ?>
           
              <div class="slider_txtfield">
                <select name="Account_id" class="form-control  select_dropdown">
                  <option value="">Select</option>
                  <?php 
				  foreach($expense_cat as $expense_key=>$expenseval){   
						switch($pageFrom){
							case ROLE_VENDOR :
							echo '<option value="'.$expenseval['EntityID'].'" '.(($expenseval['Name']=='Materials(COGS)')?"selected":"").'>'.$expenseval['Name'].'</option>';
							break;
							case COMPANY_ROLE_SUBCONTRACTOR :
							case COMPANY_ROLE_SALEPERSON:
							case COMPANY_ROLE_MANAGER:
							echo '<option value="'.$expenseval['EntityID'].'" '.(($expenseval['Name']=='Contract Labor(COGS)')?"selected":"").'>'.$expenseval['Name'].'</option>';
							break;
							case ROLE_MISCELLANEOUS :
							echo '<option value="'.$expenseval['EntityID'].'" '.(($expenseval['Name']=='Miscellaneous(COGS)')?"selected":"").'>'.$expenseval['Name'].'</option>';
							break;
						}
					}?> 
                  
                </select>
              </div>
         <?php } ?>
			


				</td>
				<td>
				<?php
				//pr($paymentData);
				$checked = '';
				if(trim($paymentData[0]['transtypename']) == '10') { $checked = 'checked="checked"';}
				?>
				<input type="checkbox" <?php echo $checked;?> name="refund[<?php echo $infoJobRecord[0]['JobBaseID'];?>]" id="refund_<?php echo $infoJobRecord[0]['JobBaseID'];?>" value="1" /> </td>
				<td><div class="slider_txtfield amounttextfield" id="jobamount<?php echo $infoJobRecord[0]['JobBaseID'];?>"> <input type="text" class="<?php if(trim($paymentData[0]['transtypename']) == '10') {echo 'colorred';}?> amount_text form-control curMask" name="amount[<?php echo $infoJobRecord[0]['JobBaseID'];?>]" id="amount_<?php echo $infoJobRecord[0]['JobBaseID'];?>" value="<?php echo (isset($paymentData[0]["Amount"]) && $paymentData[0]["Amount"]!='')?'$'.$paymentData[0]["Amount"]:'$0.00';?>"></div></td>
				
				</tr>
				</tbody>
				</table>
				</div>
				<div class="row"> <a href="javascript:void(0)" onclick="addjobrow()" ><i class=" colorgreen fa fa-sort-desc droparrow" aria-hidden="true"></i> <span class="colorblack">Add Row</span></a>
				<?php 
				$tabtype = 'payment';
				include 'payment_type.php';?>
				
					
						<div class="slider_content_row" id="makeDepositClientPayment"> 
							<a class="single_btn greenbtn">Make Deposit</a>
						</div>
                        
						<div class="slider_content_row">
                        
                        <div class="row">
                        
                        <div class="col-md-10">
                        
                        <label>Note</label>
                        
                        </div>
                        
                        <div class="col-md-90">
                        
                        <div class="slider_txtfield">
							
							<textarea class="form-control" name="note" id="note"><?php echo $paymentData[0]['Note'] ?></textarea>
						  </div>
                        
                        </div>
                        
                        </div>
						  
						  
						</div>
                        
						<div class="slider_content_row job_role_slide">
						<input type="hidden" name="paramvalue" id="paramvalue" value="<?php echo $_GET["param"];?>">
						
						<button class="double_btn greenbtn" type="submit">Save & Close</button>
						<button class="single_btn greenbtn" type="submit">Save & Add</button>
						
						<!--<div class="slider_content_row print_check" align="right">  </div>-->
						<a href="javascript:void(0)" onclick="print_jb()" class="btn blackbtn top-margin desktop_only" id="PrintExpensesJobs" title="Print Check">Print</a>

  
							<button class="double_btn redbtn" type="button">Cancel</button>
						</div>
						<div class="slider_content_row">
							
						  </div>
				</div>
		
			<?php /* ?>
			<div id="tabs-2" class="tab-pane">
			
				<input type="hidden" name="jobtype" value="<?php echo $job_id;?>" />
				<input type="hidden" name="direction" value="<?php echo $this->input->post('direction');?>"/>
				<input type="hidden" name="recipient_type" value="<?php echo $this->input->post('recipient_type');?>"/>
				
				<div class="slider_content_row">
				<div class="slider_content_row slider_content_row_50">
					<label>amount<span class="text-danger">*</span></label>
					<div class="slider_txtfield">
						<input type="text" name="amount" id="amount"  maxlength="15" class="form-control curMask" value="<?php if($this->input->post('amount')) { echo $this->input->post('amount');}elseif(isset($DefaultSalePersonDrawAmount)){ echo '$'.$DefaultSalePersonDrawAmount;} else { echo ' $0.00'; }  ?>"/>
					</div>
					<?php 
					echo '<input type="checkbox" id="check_refund" name="check_refund" value="1"> &nbsp; Refund Payment';
					?>
					<input type="hidden" id="exiting_balance" name="exiting_balance" value="<?php echo $DefaultSalePersonDrawAmount;?>">
				</div>
				 <?php 
				 $tabtype = 'splitcheck';
				 if($tabtype!='splitcheck'){?>
				<div class="slider_content_row slider_content_row_50 right">
					<label>Date<span class="text-danger">*</span></label>
					<div class="slider_txtfield">
						<input type="text" class="form-control" name="payment_date" id="payment_date_add"  value="<?php echo $this->input->get('payment_date');?>">
					</div>
				</div>
				<?php } ?>
				</div>
				<?php 
				$tabtype = 'splitcheck';
				require('payment_type.php');?>
				
					<?php if($pageFrom==COMPANY_ROLE_SALEPERSON){ ?>
						<div class="slider_content_row">
							
							<div class="slider_txtfield">
								<label>Sales Rep<span class="text-danger">*</span></label>
								<input type="text" name="sales_person" id="sales_person" class="form-control" value="<?php echo $this->input->post('sales_person');?>">
								<?php echo form_error('recipient','<p class="error">','</p>');?>
								<input type="hidden" name="recipient" id="recipient" value="<?php echo $this->input->post('recipient');?>">
							</div>
							<div class=" col-md-20" > <a id="row_modal_1" href="#" class="open-AddDialog btn bluebtn btn-primary btn-xs pull-left" data-id="saleperson_data" data-toggle="modal" data-target="#myModal_1">Browse</a> </div>
						</div>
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
									<select class="form-control select_dropdown" name="sales_person_popup" id="sales_person_popup">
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
					<?php }else if($pageFrom==ROLE_MISCELLANEOUS){ ?>
						<div id="recipitent_div" class="slider_content_row" style="clear:both;">
						  
						  <!--<input type="text" class="form-control entity_name" name="recipient" id="recipient" placeholder="Select recipient" data-parsley-required data-parsley-error-message="Recipient field is required">--> 
						  <!--<input type="hidden" class="form-control" name="entity_id" id="entity_id" value=''>-->
						  <div class="slider_txtfield">
							<label>Recipients<span class="text-danger">*</span></label>
							<select name='recipient' class='form-control  select_dropdown' data-parsley-error-message="The Recipients field is required" data-parsley-required="true" >
							  <option value=''>Select Recipitent</option>
							  <?php sort($recipitent_list);
							  foreach($recipitent_list as $res){
								   ?>
							  <option value='<?php echo $res['Name'].','.$res['EntityID'] ?>'><?php echo $res['Name'] ?></option>
							  <?php  } ?>
							</select>
						  </div>
						</div>
				<?php }else { ?>
					<div id="People_div_2" style="clear:both;"> </div>
				<?php } ?>
						<div class="slider_content_row" id="makeDepositClientPayment"> 
							<a class="single_btn greenbtn">Make Deposit</a>
						</div>
						<div class="slider_content_row">
						  
						  <div class="slider_txtfield">
							<label>Note</label>
							<textarea class="form-control" name="note" id="note"><?php echo @$_POST['note'] ?></textarea>
						  </div>
						</div>
						<div class="slider_content_row">
							<input type="hidden" name="paramvalue" id="paramvalue" value="<?php echo $_GET["param"];?>">
							<button class="double_btn greenbtn" type="submit">Save Payment</button>
							<button class="double_btn redbtn" type="button">Cancel</button>
						</div>
						<div class="slider_content_row">
							<button class="single_btn greenbtn" type="submit">Save and Add another Payment</button>
						  </div>
				</div>
			
			<div id="tabs-3" class="tab-pane">
			
				<input type="hidden" name="jobtype" value="<?php echo $job_id;?>" />
				<input type="hidden" name="direction" value="<?php echo $this->input->post('direction');?>"/>
				<input type="hidden" name="recipient_type" value="<?php echo $this->input->post('recipient_type');?>"/>
				
				<div class="slider_content_row">
				<div class="slider_content_row slider_content_row_50">
					<label>amount<span class="text-danger">*</span></label>
					<div class="slider_txtfield">
						<input type="text" name="amount" id="amount"  maxlength="15" class="form-control curMask" value="<?php if($this->input->post('amount')) { echo $this->input->post('amount');}elseif(isset($DefaultSalePersonDrawAmount)){ echo '$'.$DefaultSalePersonDrawAmount;} else { echo ' $0.00'; }  ?>"/>
					</div>
					<?php 
					echo '<input type="checkbox" id="check_refund" name="check_refund" value="1"> &nbsp; Refund Payment';
					?>
					<input type="hidden" id="exiting_balance" name="exiting_balance" value="<?php echo $DefaultSalePersonDrawAmount;?>">
				</div>
				<div class="slider_content_row slider_content_row_50 right">
					<label>Date<span class="text-danger">*</span></label>
					<div class="slider_txtfield">
						<input type="text" class="form-control" name="payment_date" id="payment_date_add"  value="<?php echo $this->input->get('payment_date');?>">
					</div>
				</div>
				</div>
				<?php 
				$tabtype = 'invoice';
				include('payment_type.php');?>
				
					<?php if($pageFrom==COMPANY_ROLE_SALEPERSON){ ?>
						<div class="slider_content_row">
							
							<div class="slider_txtfield">
								<label>Sales Rep<span class="text-danger">*</span></label>
								<input type="text" name="sales_person" id="sales_person" class="form-control" value="<?php echo $this->input->post('sales_person');?>">
								<?php echo form_error('recipient','<p class="error">','</p>');?>
								<input type="hidden" name="recipient" id="recipient" value="<?php echo $this->input->post('recipient');?>">
							</div>
							<div class=" col-md-20" > <a id="row_modal_1" href="#" class="open-AddDialog btn bluebtn btn-primary btn-xs pull-left" data-id="saleperson_data" data-toggle="modal" data-target="#myModal_1">Browse</a> </div>
						</div>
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
									<select class="form-control select_dropdown" name="sales_person_popup" id="sales_person_popup">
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
					<?php }else if($pageFrom==ROLE_MISCELLANEOUS){ ?>
						<div id="recipitent_div" class="slider_content_row" style="clear:both;">
						  
						  <!--<input type="text" class="form-control entity_name" name="recipient" id="recipient" placeholder="Select recipient" data-parsley-required data-parsley-error-message="Recipient field is required">--> 
						  <!--<input type="hidden" class="form-control" name="entity_id" id="entity_id" value=''>-->
						  <div class="slider_txtfield">
							<label>Recipients<span class="text-danger">*</span></label>
							<select name='recipient' class='form-control  select_dropdown' data-parsley-error-message="The Recipients field is required" data-parsley-required="true" >
							  <option value=''>Select Recipitent</option>
							  <?php sort($recipitent_list);
							  foreach($recipitent_list as $res){
								   ?>
							  <option value='<?php echo $res['Name'].','.$res['EntityID'] ?>'><?php echo $res['Name'] ?></option>
							  <?php  } ?>
							</select>
						  </div>
						</div>
				<?php }else { ?>
					<div id="People_div_3" style="clear:both;"> </div>
				<?php } ?>
						<div class="slider_content_row" id="makeDepositClientPayment"> 
							<a class="single_btn greenbtn">Make Deposit</a>
						</div>
						<div class="slider_content_row">
						  
						  <div class="slider_txtfield">
							<label>Note</label>
							<textarea class="form-control" name="note" id="note"><?php echo @$_POST['note'] ?></textarea>
						  </div>
						</div>
						<div class="slider_content_row">
							<input type="hidden" name="paramvalue" id="paramvalue" value="<?php echo $_GET["param"];?>">
							<button class="double_btn greenbtn" type="submit">Save Payment</button>
							<button class="double_btn redbtn" type="button">Cancel</button>
						</div>
						<div class="slider_content_row">
							<button class="single_btn greenbtn" type="submit">Save and Add another Payment</button>
						  </div>
				</div>
			<?php */ ?>
			
			</div>
			
		<div id="myModal_allchecknum_Option" class="modal fade " role="dialog">
  <div class="modal-dialog modal-lg">
    <!-- Modal content-->
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">All CheckNum </h4>
      </div>
      <div class="modal-body">
	  <p id="mail_success_msg" class="success_jc_msg"></p>
        <p>
		
		<div class="col-md-100 col-md-offset-0" id="">
	 
	  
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
     
		<?php  //<th class="col-md-30">Paid to </th>
		//pr($splitpaymentlist);
		if($splitdataArr){
		echo '<tbody>';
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
		<?php } 
		echo '</tbody>';
		}else{
		echo '<thead><tr><th colspan="6">No Record(s) found</th></tr></thead>';
		}?>
	   </table>
	  <?php } }?>

	</div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn redbtn" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
        
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="container text-center"> </div>
</div>




<div id="load_jobs_popup" class="modal fade" tabindex="-1"></div>



	

<script>

	/*function getEmpType(empid){
	
  			$.ajax({
		type: "POST",
		url:  "<?php echo site_url('jobpayment/getRecipient/');?>/"+empid,
		data: {job_base_id : '<?php echo $job_id;?>'},
		//dataType: "json",
		success: function(resp){
			
		$('#People_div').html(resp);	
		}
	    });

  }*/

	</script> 
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/docs/js/bootstrap-3.3.2.min.js"></script>
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/dist/css/bootstrap-multiselect.css" type="text/css">
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/dist/js/bootstrap-multiselect.js"></script>
<link href="<?php echo SITE_THEME;?>default/assets/css/parsley.css"/>
<script src="<?php echo SITE_THEME;?>default/assets/js/parsley.min.js" type="text/javascript"></script> 
<script type="text/javascript">

$(document).ready(function (){	
var $modal = $('#load_jobs_popup');
$('.open_modal_popup').on('click', function(){
$modal.load('<?php echo site_url('jobpayment/load_jobs/'.$job_id); ?>',{'id1': '1', 'id2': '2'},
function(){
$modal.modal('show');
});

});

	
	$('#sales_person_popup').multiselect({
							nonSelectedText: 'Un-Assigned'
						});
  
	$('#QuickAddSave').click( function() {   
		var selectedSalesPersonText = $( "#sales_person_popup option:selected" ).text();
		var selectedSalesPersonValue = $( "#sales_person_popup option:selected" ).val();
			
		$("#sales_person").val(selectedSalesPersonText);
		$("#recipient").val(selectedSalesPersonValue);
			$('#myModal_1').modal('hide');
      	
		});
		$('#addpayment').parsley();
  });
  

	</script> 

	
	
	
	


