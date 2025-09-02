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
	?>
<?php if($pageFrom != ROLE_MISCELLANEOUS)
{ ?>
<script type="text/javascript">	
	

	
$(function() {
getEmpType(<?php echo $_POST['recipient_type'];?>);
});	
</script>
<?php } ?>
<?php }else {	
	if(isset($_POST['recipient_type']) && $_POST['recipient_type']!="") { ?>
<?php if($pageFrom != ROLE_MISCELLANEOUS)
{ ?>
<script type="text/javascript">
			$(function() {
			getEmpType(<?php echo $_POST['recipient_type'];?>);
			});	
		</script>
<?php } 
	
	?>
<?php 	}else { ?>
<?php if($pageFrom != ROLE_MISCELLANEOUS)
{ ?>
<script type="text/javascript">		
				$(function() {
				getEmpType(1);
				});
			</script>
<?php } ?>
<?php   }  } ?>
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
          <form name="addpayment" id="addpayment" method="post" action="<?php echo  $actionUrl  ?>" data-parsley-validate>
            <!--<h3 class="title-sub-head">Payment Details</h3>-->
			<div class="slider_content">
				<input type="hidden" name="jobtype" value="<?php echo $job_id;?>" />
				<input type="hidden" name="direction" value="<?php echo $this->input->post('direction');?>"/>
				<input type="hidden" name="recipient_type" value="<?php echo $this->input->post('recipient_type');?>"/>
	
				<div class="slider_content_row slider_content_row_50">
					<label>amount<span class="text-danger">*</span></label>
					<div class="slider_txtfield">
						<input type="text" name="amount" id="amount"  maxlength="15" class="form-control curMask" value="<?php if($this->input->post('amount')) { echo $this->input->post('amount');}elseif(isset($DefaultSalePersonDrawAmount)){ echo '$'.$DefaultSalePersonDrawAmount;} else { echo ' $0.00'; }  ?>"/>
					</div>
				</div>
				<div class="slider_content_row slider_content_row_50 right">
					<label>Date<span class="text-danger">*</span></label>
					<div class="slider_txtfield">
						<input type="text" class="form-control" name="payment_date" id="payment_date_add"  value="<?php echo $this->input->get('payment_date');?>">
					</div>
				</div>
				<?php include 'payment_type.php';?>
				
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
							<select name='recipient' class='form-control  select_dropdown'>
							  <option value=''>Select Recipitent</option>
							  <?php foreach($recipitent_list as $res){
								   ?>
							  <option value='<?php echo $res['Name'].','.$res['EntityID'] ?>'><?php echo $res['Name'] ?></option>
							  <?php  } ?>
							</select>
						  </div>
						</div>
				<?php }else { ?>
					<div id="People_div" style="clear:both;"> </div>
				<?php } ?>
						<div class="slider_content_row">
						  
						  <div class="slider_txtfield">
							<label>Note</label>
							<textarea class="form-control" name="note" id="note"><?php echo @$_POST['note'] ?></textarea>
						  </div>
						</div>
						<div class="slider_content_row">
							<button class="double_btn greenbtn" type="submit">Save Payment</button>
							<button class="double_btn redbtn" type="button">Cancel</button>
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
<script>

	function getEmpType(empid){
  			$.ajax({
		type: "POST",
		url:  "<?php echo site_url('jobpayment/getRecipient/');?>/"+empid,
		data: {job_base_id : '<?php echo $job_id;?>'},
		//dataType: "json",
		success: function(resp){
			console.log(resp);
		$('#People_div').html(resp);	
		}
	    });

  }

	</script> 
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/docs/js/bootstrap-3.3.2.min.js"></script>
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/dist/css/bootstrap-multiselect.css" type="text/css">
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/dist/js/bootstrap-multiselect.js"></script>
<link href="<?php echo SITE_THEME;?>default/assets/css/parsley.css"/>
<script src="<?php echo SITE_THEME;?>default/assets/js/parsley.min.js" type="text/javascript"></script> 
<script type="text/javascript">

$(document).ready(function (){	
	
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
