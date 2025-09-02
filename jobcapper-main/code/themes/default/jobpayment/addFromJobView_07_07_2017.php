<?php  include 'paymentJS.php';

//pr($JobRecord);die;
$pageFrom = $this->input->get('param');
$paymentType = $this->input->get('paymentType');
$paymentAmt = 0;
/* if($pageFrom!=9 && $pageFrom!=1 && $pageFrom!=2 ){
$pageFrom = 8;
} */

 /* pr($MainPaymentData);
die(); */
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
	
			if($(".perMask").length){
				$(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});
			}
			
			if($(".curMask").length){
				$(".curMask").maskMoney({thousands:'', decimal:'.', allowZero:true, prefix: ' $'});
			}
		
			$("#statustxt").val('');
				//datepicker_field
			//$(".datepicker_field").click(function(){ $('.datepicker_field_input').datepicker().datepicker( "show" );});
			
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
		//$('#recipient').val(ui.item.data.PersonID);		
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
          <form name="addpayment" class="commen_payment_form" id="addpayment" method="post" action="<?php echo  $actionUrl  ?>" data-parsley-validate>
            <!--<h3 class="title-sub-head">Payment Details</h3>-->
			
			  
			<div class="slider_content tab-content">
			<div id="tabs-1" class="tab-pane active">
			<input type="hidden" name="jobtype" id="main_job_id" value="<?php echo $infoJobRecord[0]['JobBaseID'];?>" />
			<input type="hidden" name="direction" value="<?php echo $this->input->post('direction');?>"/>
			<input type="hidden" name="recipient_type" value="<?php echo $this->input->post('recipient_type');?>"/>
			<?php
			if(isset($_GET["paymentsubmittype"]) && $_GET["paymentsubmittype"]=='paybalance'){
			?>
			<input type="hidden" name="paymentsubmittype_balance" id="paymentsubmittype_balance" value="<?php echo $_GET["paymentsubmittype"];?>"/>
			<?php } ?>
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
				<?php 
				//pr($salesperson);
				
				if($pageFrom==COMPANY_ROLE_SALEPERSON){ ?>
						<div class="row">
                        
                        <div class="col-md-30 cstm_offset2">
                        
                        <label>Sales Rep<span class="text-danger">*</span></label>
                        
                        </div>
                        
                        <div class="col-md-70">
                        
                        <div class="slider_txtfield">
								<?php /* ?><input type="text" name="sales_person" id="sales_person" class="form-control" value="<?php echo $this->input->post('sales_person');?>">
								<?php echo form_error('recipient','<p class="error">','</p>');?>
								<input type="hidden" name="recipient" id="recipient" value="<?php echo $this->input->post('recipient');?>"><?php */ ?>
								<select onchange="updateDefaultCategory(this)" class="form-control select_dropdown  parsley-error" name="recipient" id="sales_person_popup" data-parsley-required="true" data-parsley-error-message="">
									<optgroup label="Sales Rep">
									  <?php 
									  $entityArr = array();
										 if(!empty($salesperson)){
											foreach($salesperson as $key => $saleperson){	$selected = '';
											 $entityArr[] =  $saleperson["EntityID"];
											if($this->input->post('sales_person_popup') == $saleperson['PersonID'] ){
												$selected = 'selected="selected"';
											}
										
										if($paymentData[0]['EntityID']==$saleperson["EntityID"]){
										$selected = 'selected="selected"';
										}	
										
										echo '<option data-tbl="Sales_Rep" value="'.$saleperson['EntityID'].'" '.$selected.'>'.$saleperson['SalePersonName'].' [Sales Rep]</option>';
										}
										} 
										echo '</optgroup>';
				echo '<optgroup label="Person">';
										if(!empty($RecList['Person'])){
											foreach($RecList['Person'] as $person){	
											$selected = '';
										if(!in_array($person['EntityID'],$entityArr)) {		
										if($paymentData[0]['EntityID']==$person["EntityID"]){
											$selected = 'selected="selected"';
										}	
										
										echo '<option data-tbl="Person" value="'.$person['EntityID'].'" '.$selected.'>'.$person['label'].'  [Person]</option>';
										}
										}
										}
										echo '</optgroup>';
				echo '<optgroup label="Client">';
										if(!empty($RecList['Client'])){
											foreach($RecList['Client'] as $client){	
											
										$selected = '';
										if($paymentData[0]['EntityID']==$client["EntityID"]){
											$selected = 'selected="selected"';
										}	
										
										echo '<option data-tbl="Client" value="'.$client['EntityID'].'" '.$selected.'>'.$client['label'].' [Client]</option>';
										}
										}
										echo '</optgroup>';
				echo '<optgroup label="Vendor">';
										if(!empty($RecList['Vendor'])){
											foreach($RecList['Vendor'] as $vendor){	
											
										$selected = '';
										if($paymentData[0]['EntityID']==$vendor["EntityID"]){
											$selected = 'selected="selected"';
										}	
										
										echo '<option data-tbl="Vendor" value="'.$vendor['EntityID'].'" '.$selected.'>'.$vendor['label'].'  [Vendor]</option>';
										}
										}
										echo '</optgroup>';
										
										?>
									</select>
								
								
							</div>
                        
                        </div>
						<!-- browse button for open recipient popup -->
						<!-- <div class="col-md-82 cstm_offset2"><a id="row_modal_1" href="#" class="open-AddDialog btn bluebtn btn-primary btn-xs pull-left" data-id="saleperson_data" data-toggle="modal" data-target="#myModal_1">Browse</a></div>
							-->	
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
									<label>Payee </label>
									<select class="form-control select_dropdown parsley-error" name="sales_person_popup" id="sales_person_popup" data-parsley-required="true" data-parsley-error-message="">
									  <?php 
										if(!empty($salesperson)){
											foreach($salesperson as $key => $saleperson){	$selected = '';
											if($this->input->post('sales_person_popup') == $saleperson['PersonID'] ){
												$selected = 'selected="selected"';
											}
											
											
											
										echo '<option value="'.$saleperson['PersonID'].'" '.$selected.'>'.$saleperson['SalePersonName'].' [Sales Rep]</option>';
										}
										}
										
										?>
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
                        <label>Payee<span class="text-danger">*</span></label>
                        </div>
                        <div class="col-md-70">
                        
						  <div class="slider_txtfield">
							<?php
							$reciArr = array();
							
							foreach($recipitent_list as $res){
							$reciArr[$res["category"]][] = $res;
							
							}
													
							?>
							<select id='recipient' name='recipient' onchange="updateDefaultCategory(this)" class='form-control  select_dropdown parsley-error' data-parsley-error-message="" data-parsley-required="true" >
							  <option value=''>Select Payee</option>
							  <?php 
							  
							  $contractlaourcogs = array('');
							  foreach($reciArr as $ckey=>$recipitent_list){
							  if($ckey=='Micellaneous' or $ckey==''){
							  continue;
							  }
							  sort($recipitent_list);
							  if($ckey!=''){
							  echo '<optgroup label="'.$ckey.'">';
							  }
							  foreach($recipitent_list as $res){
							  $tbl = '';
							  $usertype = '';
							  if($res['pentity']>0){
							  $tbl = 'person';
							  $usertype = '';
							  }else if($res['ventity']>0){
							  $tbl = 'vendor';
							  $usertype = '';
							  }else if($res['centity']>0){
							  $tbl = 'client';
							  $usertype = '';
							  }else{
							  $tbl = 'misc';
							  $usertype = '';
							  }
							  $selectedtextpayee = '';
							  if(isset($_GET["paymentsubmittype"]) && $_GET["paymentsubmittype"]=='paybalance'){
								if($res['EntityID']==$_GET["entityid"]){
								 $selectedtextpayee = 'selected';
								
								}
								}
								if($res['EntityID']==$paymentData[0]['EntityID']){ 
								 $selectedtextpayee =  "selected" ;
								 
								 }
								
							
								
								
											
							  ?>
							  <option class="misc_data <?php echo $res["TableName"];?>data" data-tbl="<?php echo $res["TableName"];?>" value='<?php echo $res['Name'].'~'.$tbl.','.$res['EntityID'] ?>' <?php echo $selectedtextpayee;?>><?php echo $res['Name']; ?> [<?php echo $res["TableName"];?>]</option>
							  <?php  } ?>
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
						<input type="text" class="form-control datepicker_field_input" name="payment_date" id="payment_date_add"  value="<?php echo (isset($paymentData[0]['Date']) && $paymentData[0]['Date']!='')?mdate($this->config->item('dateFormatString'),strtotime($paymentData[0]['Date'])):$this->input->get('payment_date');?>">
					</div>
                    </div>
                    </div>
				</div>
                </div>
				</div>
                
				<div class="slider_content_row">
				<?php //pr($infoJobRecord);?>
				
				<div class="modal fade" id="myModal_Browse_Jobs" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>		
				<table class="cstm_tbl2" id="slider_table">
				<thead>
				<tr class="modified_head_tbl">
				<th>Action </th><th>Job </th><th>Category </th><th>Refund </th><th>Amount </th>
				</tr>
				</thead>
				<tbody>
				<?php
				
				//pr($paymentAllData);	
				$tri  = 1;
				if(!empty($paymentAllData)){
				foreach($paymentAllData as $Paydata){
				//pr($Paydata);
				
				?>
				<tr class="middle_row">
				<td class="firstcolwidth"> 
				<?php 
				if($this->input->get('param')!=ROLE_CLIENT){
				?><a href="javascript:void(0)" id="open_modal_popup" class="open_modal_popup colorblack" onclick="getJobs(this,'<?php echo $Paydata["ID"];?>')" tabindex="-1" >Browse</a><?php } ?>
				
				<a href="javascript:void(0)" class="open_modal_popup colorblack" onclick="removethisrow(this)">Remove</a>
			
				<a class="table_ico fa fa-search green_ico" href="<?php echo site_url('view-job/'.$Paydata["infoJobRecord"][0]['JobBaseID']);?>" ></a>   </td>
				<td> <?php
				if(isset($Paydata["infoJobRecord"][0]['JobNumber']) && $Paydata["infoJobRecord"][0]['JobNumber']!=''){
				echo $Paydata["infoJobRecord"][0]['JobPreset'].'-'.$Paydata["infoJobRecord"][0]['JobNumber'].' '.$Paydata["infoJobRecord"][0]['ClientName'];
				}else{
				echo 'No Job';
				}
				?></td>
				<td class="payment_category_column"> 
				
				
<?php 

if($pageFrom==COMPANY_ROLE_SUBCONTRACTOR || $pageFrom == ROLE_VENDOR || $pageFrom == ROLE_MISCELLANEOUS || $pageFrom==COMPANY_ROLE_SALEPERSON || $pageFrom==COMPANY_ROLE_MANAGER){  

?>
           
              <div class="slider_txtfield">
                <select name="Account_id[][<?php echo $Paydata["infoJobRecord"][0]['JobBaseID'];?>]" class="form-control  select_dropdown paymentcategory_dropdown parsley-error" data-parsley-required="true" data-parsley-error-message="">
                  <option value="">Select</option>
                  <?php 
				  
				 /*  foreach($expense_cat as $expense_key=>$expenseval){   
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
					} */
					
					foreach($expense_cat as $AccountGroupkey => $AccountGroupValue){
					echo '<optgroup label="'.key($AccountGroupValue).'">';
					foreach($AccountGroupValue[key($AccountGroupValue)] as $expense_key=>$expenseval){   
					    $selectedtext =  "";
						
						if(in_array($Paydata['EntityType'],array('CON','SAL','MAN')) && $expenseval['EntityID']==$Paydata['EntityType'].'_'.$Paydata['Debit']){
						 $selectedtext = "selected" ;
						
						}elseif($expenseval['EntityID']==$Paydata['Debit']) { $selectedtext = "selected" ;}
						echo '<option value="'.$expenseval['EntityID'].'"  '.$selectedtext.' >'.$expenseval['Name'].'</option>';
					
					} 
					}
					?> 
                </select>
              </div>
         <?php } ?>
			  </td>
			  <td>
				<?php
				$checked = '';
				if(trim($Paydata["transtypename"]) == '10') { $checked = 'checked="checked"';}
				?>
				<input type="checkbox" <?php echo $checked;?> name="refund[][<?php echo $Paydata["infoJobRecord"][0]['JobBaseID'];?>]" id="refund_<?php echo $Paydata["infoJobRecord"][0]['JobBaseID'];?>" value="1"  tabindex="-1" /> </td>
				<td><div class="slider_txtfield amounttextfield" id="job_amount<?php echo $Paydata["infoJobRecord"][0]['JobBaseID'];?>"> <input type="text" class="<?php if(trim($Paydata["transtypename"]) == '10') {echo 'colorred';}?> amount_text form-control curMask jobamount<?php echo $Paydata["infoJobRecord"][0]['JobBaseID'];?> totalamount" name="amount[][<?php echo $Paydata["infoJobRecord"][0]['JobBaseID'];?>]" id="amount_<?php echo $Paydata["infoJobRecord"][0]['JobBaseID'];?>" value="<?php echo (isset($Paydata["Amount"]) && $Paydata["Amount"]!='')?'$'.$Paydata["Amount"]:'$0.00';?>" onclick="calulateamount('<?php echo $infoJobRecord[0]['JobBaseID'];?>')" onblur="calulateamount('<?php echo $infoJobRecord[0]['JobBaseID'];?>')" onkeyup="calulateamount('<?php echo $infoJobRecord[0]['JobBaseID'];?>')" />
				
				<input name="addamount[][<?php echo $Paydata["infoJobRecord"][0]['JobBaseID'];?>]" value="<?php echo $Paydata["ID"];?>" type="hidden" />
				 </div></td>
				
				</tr>
				<?php
				
				$paymentAmt += $Paydata["Amount"];
				
				} 
				}else{
				
				////single record
				?>
				<tr class="middle_row">
				<td class="firstcolwidth">
				<?php 
				if($this->input->get('param')!=ROLE_CLIENT){
				?>
				<a href="javascript:void(0)" id="open_modal_popup" class="open_modal_popup colorblack" onclick="getJobs(this,'<?php echo $paymentData[0]["PaymentID"];?>')"  tabindex="-1">Browse</a> <?php } ?>
				
				<a href="javascript:void(0)" class="open_modal_popup colorblack" onclick="removethisrow(this)">Remove</a>
				
				<a class="table_ico fa fa-search green_ico" href="<?php echo site_url('view-job/'.$infoJobRecord[0]['JobBaseID']);?>" tabindex="-1" ></a>   </td>
				<td> <?php 
				
				if(isset($infoJobRecord[0]['JobPreset']) && $infoJobRecord[0]['JobPreset']!=''){
				echo $infoJobRecord[0]['JobPreset'].'-'.$infoJobRecord[0]['JobNumber'].' '.$infoJobRecord[0]['ClientName'];
				}else{
				echo 'No Job';
				}
				
				?></td>
				<td class="payment_category_column"> 
				
				
<?php 


if($pageFrom==COMPANY_ROLE_SUBCONTRACTOR || $pageFrom == ROLE_VENDOR || $pageFrom == ROLE_MISCELLANEOUS || $pageFrom==COMPANY_ROLE_SALEPERSON || $pageFrom==COMPANY_ROLE_MANAGER){  ?>
           
              <div class="slider_txtfield">
                <select name="Account_id[][<?php echo $infoJobRecord[0]['JobBaseID'];?>]" class="form-control  select_dropdown paymentcategory_dropdown parsley-error" data-parsley-required="true" data-parsley-error-message="">
                  <option value="">Select</option>
                  <?php 
				  /* foreach($expense_cat as $expense_key=>$expenseval){   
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
						
					} */
					
					foreach($expense_cat as $AccountGroupkey => $AccountGroupValue){
					echo '<optgroup label="'.key($AccountGroupValue).'">';
					foreach($AccountGroupValue[key($AccountGroupValue)] as $expense_key=>$expenseval){  
					    $selectedtext =  "";
						
						if(in_array($paymentData[0]["EntityType"],array('CON','SAL','MAN')) && $expenseval['EntityID']==$paymentData[0]['EntityType'].'_'.$paymentData[0]['Debit']){
						 $selectedtext = "selected" ;
						
						}elseif($expenseval['EntityID']==$paymentData[0]['Debit']) { $selectedtext = "selected" ;}
						
						echo '<option value="'.$expenseval['EntityID'].'"  '.$selectedtext.' >'.$Paydata['Debit'].$expenseval['Name'].'</option>';
					
					}
				}
					?> 
                  
                </select>
              </div>
         <?php } ?>
				</td>
				<td>
				<?php
				$checked = '';
				if(trim($paymentData[0]["transtypename"]) == '10') { $checked = 'checked="checked"';}
				?>
				<input type="checkbox"  tabindex="-1" <?php echo $checked;?> name="refund[][<?php echo $infoJobRecord[0]['JobBaseID'];?>]" id="refund_<?php echo $infoJobRecord[0]['JobBaseID'];?>" value="1" /> </td>
				<td><div class="slider_txtfield amounttextfield" id="job_amount<?php echo $infoJobRecord[0]['JobBaseID'];?>"> <input type="text" class="<?php if(trim($paymentData[0]["transtypename"]) == '10') {echo 'colorred';}?> amount_text form-control curMask jobamount<?php echo $infoJobRecord[0]['JobBaseID'];?> totalamount" name="amount[][<?php echo $infoJobRecord[0]['JobBaseID'];?>]" id="amount_<?php echo $infoJobRecord[0]['JobBaseID'];?>" value="<?php echo (isset($paymentData[0]["Amount"]) && $paymentData[0]["Amount"]!='')?'$'.$paymentData[0]["Amount"]:'$0.00';?>" onclick="calulateamount('<?php echo $infoJobRecord[0]['JobBaseID'];?>')" onblur="calulateamount('<?php echo $infoJobRecord[0]['JobBaseID'];?>')" onkeyup="calulateamount('<?php echo $infoJobRecord[0]['JobBaseID'];?>')">
				
				<input name="addamount[][<?php echo $infoJobRecord[0]['JobBaseID'];?>]" value="<?php echo $paymentData[0]["PaymentID"];?>" type="hidden" />
				
				</div>
				
				</td>
				
				</tr>
				
				<?php
				$paymentAmt += $paymentData[0]["Amount"];
				}
				?>
				</tbody>
				</table>
				</div>
				
				<div class="slider_content_row" > 
				<div class="col-md-30">
				<?php 
				
				if($this->input->get('param')!=ROLE_CLIENT){
				?>
				<a href="javascript:void(0)" onclick="getJobs('new','')" tabindex="-1" ><i class=" colorgreen fa fa-sort-desc droparrow" aria-hidden="true"></i> <span class="colorblack"  >Add Row</span></a>&nbsp;  
				<?php } ?> </div> 
				
				<div class="col-md-35">Job Amount : <span id="jobamount" >$0.00</span></div> 
				<div  class="col-md-35">Total Amount : <span id="totalamount">$0.00 </span> </div>
				</div>
				
				<!--addjobrow()-->
				<div class=""> 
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
						<?php
						if(isset($paymentData[0]["PaymentID"]) && $paymentData[0]["PaymentID"]!=''){
						?>
						<div class="slider_content_row job_role_slide">
						<button class="double_btn redbtn" type="button" onclick="deleteSlidePayment('paymentRec','<?php echo site_url('jobpayment/delete/'.$paymentData[0]["PaymentID"].'?from=viewjob&param='.$pageFrom)?>','<?php echo $paymentData[0]["Amount"];?>','<?php echo $paymentType; ?>','<?php echo $paymentAmt;?>','<?php echo $paymentData[0]["PaymentID"];?>')">Delete</button>
						
						</div>
						
						<?php } ?>
				</div>
			</div>
		
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<div id="slider_category_field_data" style="display:none" >
  <option value="">Select</option>
  <?php 
	
	if($pageFrom==7){
	$catselectedText="Materials(COGS)";
	}
	if($pageFrom==3){
	$catselectedText="Contract Labor(COGS)";
	}
	if($pageFrom==8){
	$catselectedText="Miscellaneous(COGS)";
	}
	if($pageFrom==1){
	$catselectedText="Contract Labor(COGS)";
	}
	if($pageFrom==2){
	$catselectedText="Contract Labor(COGS)";
	}
  
	
	foreach($expense_cat as $AccountGroupkey => $AccountGroupValue){
		echo '<optgroup label="'.key($AccountGroupValue).'">';
		foreach($AccountGroupValue[key($AccountGroupValue)] as $expense_key=>$expenseval){ 
		
		$selectedtext =  "";
		
		if($expenseval['Name']==$catselectedText) { $selectedtext = "selected" ;}
		if($expenseval['EntityID']==$paymentData[0]['Debit']) { $selectedtext = "selected" ;}
		
		
		echo '<option value="'.$expenseval['EntityID'].'"  '.$selectedtext.' >'.$expenseval['Name'].'</option>';
	}
	echo ' </optgroup>';
	}
	?> 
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
		//$("#recipient").val(selectedSalesPersonValue);
			$('#myModal_1').modal('hide');
      	
		});
		$('#addpayment').parsley();
  });
  
  
  

	</script> 

	
	
	


