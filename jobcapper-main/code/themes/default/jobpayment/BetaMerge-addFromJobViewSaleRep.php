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
<link href="<?php echo SITE_THEME;?>default/assets/css/parsley.css"/>
<script src="<?php echo SITE_THEME;?>default/assets/js/parsley.min.js" type="text/javascript"></script>
<script type="text/javascript">
	
	 $(function(){
			$(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});
			$(".curMask").maskMoney({thousands:'', decimal:'.', allowZero:true, prefix: ' $'});
			$("#statustxt").val('');
		});
	</script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskedinput.min.js" type="text/javascript"></script>
<script type="text/javascript">
$(function(){        
$(".phone_number").mask("(999)-999-9999");        
});</script>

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
    <div class="col-md-100">
      <div class="panel panel-default">
        <form name="addpayment" id="addpayment" method="post" action="<?php echo  $actionUrl  ?>" data-parsley-validate>
          <div class="slider_content">
            <h3 class="title mrgnnHeadtitle"><?php echo $title; ?></h3>
            <?php if(check_privileges('view-rep-commission')==true) { ?>
            <div class="mobile_only_table mobile_accordian">
              <div class="table_head_parent">
                <div class="table_row">
                  <div class="table_head">Rep Comissions</div>
                  <div class="table_head">$</div>
                  <div class="table_head">%</div>
                </div>
              </div>
              <div class="table_data_parent">
                <div class="accordion">
                  <h3><span>Total Job Commission Earned</span></h3>
                  <div class="table_row">
                    <div class="table_data">Total Job Commission Earned:</div>
                    <div class="table_data">$<?php echo number_format($TotalRepCommission,2);?></div>
                    <div class="table_data"><?php echo number_format($TotalRepCommissionPercentage,2);?> %</div>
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
                  <th align="right" style="text-align:right">%</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Total Job Commission Earned:</td>
                  <td align="left">$<?php echo number_format($TotalRepCommission,2);?></td>
                  <td align="right"><?php echo number_format($TotalRepCommissionPercentage,2);?> %</td>
                </tr>
                <tr>
                  <td>Payments From Detail:</td>
                  <td align="left"><?php  echo '$'.number_format($CommissionPaid,2);?></td>
                  <td align="right"></td>
                </tr>
                <tr>
                  <td>Commission Balance:</td>
                  <td align="left">$<?php echo number_format($CommissionBalanceDueRep,2);?></td>
                  <td align="right"><?php  
													if($CommissionBalanceDueRepPercentage > 0) {
														echo number_format($CommissionBalanceDueRepPercentage,2);
													} else { echo '0.00';} ?>
                    % </td>
                </tr>
                <tr>
                  <td>Draw Available:</td>
                  <td align="left">$
                    <?php
													echo  number_format ($AvailableDrawAmount,2);?></td>
                  <td align="right"><?php   echo number_format($AvailableDrawAmountnPercentage,2);?>
                    % </td>
                </tr>
              </tbody>
            </table>
            <?php 
						} ?>
            <input type="hidden" name="jobtype" value="<?php echo $job_id;?>">
            <input type="hidden" name="direction" value="<?php echo $this->input->post('direction');?>">
            <input type="hidden" name="recipient_type" value="<?php echo $this->input->post('recipient_type');?>">
            <div class="slider_content_row slider_content_row_50">
              <label class="control-label">Amount:<span class="text-danger">*</span></label>
              <div class="slider_txtfield">
                <input type="text" name="amount" id="amount"  maxlength="15" class="form-control curMask" value="<?php if($this->input->post('amount')) { echo $this->input->post('amount');}elseif(isset($DefaultSalePersonDrawAmount)){										echo '$'.$DefaultSalePersonDrawAmount;									} else { echo ' $0.00'; }  ?>">
                <?php echo form_error('amount','<p class="error">','</p>');?></div>
            </div>
            <div class="slider_content_row slider_content_row_50 right">
              <label class="control-label">Date:<span class="text-danger">*</span></label>
              <div class="slider_txtfield">
                <input type="text" class="form-control" name="payment_date" id="payment_date_add"  value="<?php echo $this->input->get('payment_date');?>">
                <?php echo form_error('job_date','<p class="error">','</p>');?> </div>
            </div>
            <?php include 'payment_type.php'; 
								if($pageFrom==COMPANY_ROLE_SALEPERSON){ ?>
            <div class="slider_content_row">
              <div class="slider_txtfield">
                <label class="control-label">Sales Rep:<span class="text-danger">*</span></label>
                <input type="text" name="sales_person" id="sales_person" class="form-control" data-parsley-required  data-parsley-error-message="The Sale Person field is required" value="<?php echo $this->input->post('sales_person');?>" >
                <input type="hidden" name="recipient" id="recipient" value="<?php echo $this->input->post('recipient');?>">
              </div>
            </div>
            <div class="slider_content_row"> <a id="row_modal_1" href="#" class="single_btn greenbtn" data-id="saleperson_data" data-toggle="modal" data-target="#myModal_1">Browse</a>
              <?php if($user_role_id == USER_ROLE_FREE_USER && $totalcount >= FREE_USER_ADD_LIMIT ){ ?>
              <!--<a id="row_modal_1" href="#" onclick="ShowFreeUserLimitMessage('Salesperson')" class="double_btn greenbtn" data-id="Add" data-toggle="modal" data-target="#myModal_Add">Add </a>-->
              <?php }else{ ?>
              <!--<a href="#" class="double_btn greenbtn" data-id="Salesperson" data-toggle="modal" data-target="#myModal_AddSalesRep"> Add </a>-->
              <?php } ?>
            </div>
            <div class="slider_content_row">
              <div class="slider_txtfield">
                <label class="control-label">Note :</label>
                <textarea class="form-control" name="note" id="note"><?php echo @$_POST['note'] ?></textarea>
              </div>
            </div>
            <?php //include 'quickadd.php'; ?>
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
                        <div class="slider_content_row_2">
                          <label>Sales Rep </label>
                          <div class="slider_txtfield">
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
                          </div>
                          <div class="help-block with-errors"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <div class="slider_content_row_2">
                      <input class="double_btn redbtn" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
                      <input class="double_btn greenbtn" type="button" value="Save" id="QuickAddSave">
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- ends Browse Sale Rep Form -->
            <?php 
								}else { ?>
            <div id="People_div"></div>
            <?php 
								} ?>
            <div class="slider_content_row">
              <button class="double_btn greenbtn" type="submit">Save Payment</button>
              <button class="double_btn redbtn" type="button">Cancel</button>
            </div>
          </div>
        </form>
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
		$('#People_div').html(resp);	
		}
	    });
		
  }

	</script> 
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/docs/js/bootstrap-3.3.2.min.js"></script>
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/dist/css/bootstrap-multiselect.css" type="text/css">
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/dist/js/bootstrap-multiselect.js"></script> 
<script type="text/javascript">

$(document).ready(function (){
		$('#addpayment').parsley();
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
<!-- Free User Add Limit -->
<div class="modal fade" id="myModal_Add" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"> </div>
<script type="text/javascript">

</script> 
