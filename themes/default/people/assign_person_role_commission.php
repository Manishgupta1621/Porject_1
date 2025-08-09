<?php /* <script src="<?php echo SITE_THEME;?>default/assets/js/1.10.2jquery.min.js" type="text/javascript"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskedinput.min.js" type="text/javascript"></script>
<script type="text/javascript">
$(function(){
$(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});
$(".curMask").maskMoney({thousands:'', decimal:'.', allowZero:true, prefix: '$'});
});

</script> */ ?>
<?php 
if(isset($SelectedPersonRole) && is_array($SelectedPersonRole) && count($SelectedPersonRole)>0) {
	if(isset($SelectedPersonRole['1']) && $SelectedPersonRole['1']!='' ){
?>
<div class="col-md-100 zsecondsection margin-top-40">
<h3 class="title">Commission Options</h3>
<div class="assignRoleMain clearfix">
<div class="assignMrgnTop">
<?php 
		if(isset($SelectedPersonRole) && is_array($SelectedPersonRole) && count($SelectedPersonRole)>0) {
		foreach($SelectedPersonRole as $person_role_key=>$person_role_value){
			/* if($person_role_key!="0" && !empty($person_role_value) && $person_role_value!="" && $person_role_value!="0") { */
			$PersonPaymentSettingData = $PaymentSettingData;
				
			if($person_role_key == "1" && !empty($person_role_value) && $person_role_value!="" && $person_role_value!="0") {
			//pr($PersonPaymentSettingData)
			if(isset($get_person_role) && count($get_person_role)>0 && is_array($get_person_role))  {	
				foreach($get_person_role as $person_role){
					if($person_role_key==$person_role['CompanyRoleID']){
						$PersonPaymentSettingData = $person_role;
						if($PersonPaymentSettingData['CommissionOnProfit']=='' || $PersonPaymentSettingData['CommissionOnProfit']==NULL){
							$PersonPaymentSettingData = $PaymentSettingData;
						}						
					}					
				}
			}
		?>
			
		
			<h3><?php echo $person_role_value;?></h3>
            
			<div class="comison_opt">
            
            <div class="row">
            <div class="col-md-47">
			<label class="labelCommsion fleft">
			Commission on Profit
			</label>
			<div class="dataCommsion fleft">
            	
			<div class="plus_sign2">
				<label class="fleft small_label"><strong>Percentage: </strong></label>			
				<input type="text" name="CommissionOnProfit[<?php echo $person_role_key;?>]" value="<?php echo $PersonPaymentSettingData['CommissionOnProfit'];?> %"  class="form-control perMask" />
				</div>
                
				<div class="col-md-100" style="display:none">
						    <label class="fleft col-md-100 small_label"><strong>Flat: </strong></label>
				<input type="text" name="FlatCommOnProfit[<?php echo $person_role_key;?>]" value="$<?php echo $PersonPaymentSettingData['FlatCommOnProfit'];?>"  class="form-control curMask" />
				</div>

			</div>
            </div>
            <div class="col-md-6"></div>
            <div class="col-md-47">
			<label class="labelCommsion fleft">Commission on Gross</label>
			<div class="dataCommsion fleft">
			<div class="">
						    <label class="fleft small_label"><strong>Percentage: </strong></label>
				<input type="text" name="CommissionOnGross[<?php echo $person_role_key;?>]"value="<?php echo $PersonPaymentSettingData['CommissionOnGross'];?> %"  class="form-control perMask" />
				</div>
				
		
		</div>
            </div>
			</div>
            <div class="row">
     		<div class="col-md-100">
			
				<div class="dataCommsion fleft flate_sep">
						    <label class="fleft small_label"><strong>Flat: </strong></label>
					<input type="text" name="FlatCommOnGross[<?php echo $person_role_key;?>]" value="$<?php echo $PersonPaymentSettingData['FlatCommOnGross'];?>"  class="form-control curMask" />
                     <p class="flate_txt">Flat amount added to base Comm.</p>
					</div>
               
		
		</div>
        
	</div>
            <div class="row">
            <div class="col-md-47">
                <label class="labelCommsion fleft">
                Draw on Client Payments
                </label>
                <div class="dataCommsion fleft">
                <div class="plus_sign2">
                          <label class="fleft small_label"><strong>Percentage: </strong></label>
                        <input type="text" name="DrawOnClientPayments[<?php echo $person_role_key;?>]" value="<?php echo $PersonPaymentSettingData['DrawOnClientPayments'];?> %"  class="form-control perMask">
                        </div>
                        
                        <div class="col-md-50" style="display:none">
                                    <label class="fleft col-md-100 small_label"><strong>Flat: </strong></label>
                            <input type="text" name="FlatDrawOnClientPayments[<?php echo $person_role_key;?>]" value="$<?php echo $PersonPaymentSettingData['FlatDrawOnClientPayments'];?>"  class="form-control curMask" />
                            </div>
                    
                </div>
                </div>
            <div class="col-md-6"></div>
            <div class="col-md-47">
                <label class="labelCommsion fleft">Company Overhead</label>
                <div class="dataCommsion fleft">
                <div class="">
                 <label class="fleft small_label"><strong>Percentage: </strong></label>
                <input type="text" name="OverheadCosts[<?php echo $person_role_key;?>]" value="<?php echo $PersonPaymentSettingData['OverheadCosts'];?> %" class="form-control perMask">
               
                </div>
                
                
                </div>
            
                </div>
            </div>
            <div class="row">
                
                <div class="col-md-100">
                
                <div class="dataCommsion fleft flate_sep">
                      <label class="fleft small_label"><strong>Flat: </strong></label>
                    <input type="text" name="FlatOverheadCosts[<?php echo $person_role_key;?>]" value="$<?php echo $PersonPaymentSettingData['FlatOverheadCosts'];?>"  class="form-control curMask" />
                        <input type="hidden" name="ManagementFee[<?php echo $person_role_key;?>]" value="0.00" class="perMask">
                        <p class="flate_txt">Flat amount added to base Draw.</p>
                        </div>
                
                </div>

            </div>
            <div class="row">
            <div class="col-md-100">
            <label class="labelCommsion fleft">Draw on Contract Amount</label>
            
            <div class="dataCommsion fleft">
            
            <label class="fleft small_label"><strong>Percentage: </strong></label>
            <input type="text" name="DrawOnContractAmount[<?php echo $person_role_key;?>]" value="<?php echo $PersonPaymentSettingData['DrawOnContractAmount'];?> %"  class="form-control perMask">
            
            </div>
            
            </div>
            
            </div>
            <div class="row">
            <div class="col-md-100">
            
            <div class="dataCommsion fleft">
            
            <label class="fleft small_label"><strong>Flat: </strong></label>
            <input type="text" name="FlatDrawOnContractAmount[<?php echo $person_role_key;?>]" value="$<?php echo $PersonPaymentSettingData['FlatDrawOnContractAmount'];?>"  class="form-control curMask" />
            <p class="flate_txt">Flat amount added to base Overhead.</p>
            
            </div>
            
            </div>
            </div>
            
<?php } } } ?>
</div>
</div>
	<?php } } ?>
<!-- end second section-->