<?php include('peopleJS.php');?>
<script src="<?php echo SITE_THEME;?>default/assets/js/1.10.2jquery.min.js" type="text/javascript"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskedinput.min.js" type="text/javascript"></script><!-- just necessary for syntax highlight -->
<script type="text/javascript">
$(function(){
$(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});
$("#phone_number").mask("(999)-999-9999");
$("#people_type1").prop("disabled", true);
});
function checkAdjuster(){
if($("#adjuster").is(':checked')){
$("#insurance_company").val('Insurance Company 1');
$("#InsuranceCompany").show();
} else {
$("#insurance_company").val('');
$("#InsuranceCompany").hide();
}
}
</script>
<?php		
$adjusterChecked ='';
if(isset($PeopleDetails[0]['insuranceadjusterID']) && $PeopleDetails[0]['insuranceadjusterID']!="")  {
$adjusterChecked = 'checked="checked"';
?>
<script type="text/javascript">
$(function(){
$("#InsuranceCompany").show();
});
</script>
<?php } ?>
<?php	$installerChecked ='';	if(isset($PeopleDetails[0]['CompanyRoleID']) && $PeopleDetails[0]['CompanyRoleID']=="3")  {		?>
<script type="text/javascript"> $(function(){		$("#Installer").show(); });</script>
<?php } ?>

<div id="add_venderpage">
  <div class="container"> 
    <!--Add People-->
    <div class="col-md-100 small_row_release">
      <div class="row">
        <h3 class="title">View People</h3>
        <div class="col-md-100"> 
          <!--first col-->
          <div class="col-md-50 col-sm-50 col-xs-100 top-margin small_row_release">
            <div class="margin-top-40">
              <h3 class="title-sub-head text-center">People Details</h3>
            </div>
            <input type="hidden" name="addressID" value="<?php echo $PeopleDetails[0]['addressID'] ?>">
            <div class="top-margin clearfix col-md-50 col-sm-50 col-xs-100">
              <label class="col-md-100 full_label">Name: </label>
              <div class=" col-md-100"> <?php echo $PeopleDetails[0]['FirstName']." ". $PeopleDetails[0]['LastName'] ?></div>
            </div>
            <div class="top-margin clearfix col-md-50 col-sm-50 col-xs-100">
              <label class="col-md-100 full_label">Email Address: </label>
              <div class=" col-md-100"> <?php echo $PeopleDetails[0]['EmailAddress'] ?> </div>
            </div>
            <?php	 $people_type = $PeopleDetails[0]['CompanyRoleID']; ?>
            <div class="top-margin clearfix col-md-50 col-sm-50 col-xs-100">
              <label class="col-md-100 full_label">Company Role: </label>
              <div class=" col-md-100">
                <?php 

foreach($CompanyRole as $companyRole) { 
$selectedPeopleType = '';
if(isset($people_type) && $people_type!="" && $people_type == $companyRole['ID']) {
echo $companyRole['Label'];
}	}		
?>
              </div>
            </div>
            <div class="top-margin clearfix col-md-50 col-sm-50 col-xs-100">
              <label class="col-md-100 full_label">Address :</label>
              <div class=" col-md-100"> <?php echo $PeopleDetails[0]['AddressLine1'] ?><br>
                <?php if($PeopleDetails[0]['AddressLine2']!="" ) {echo $PeopleDetails[0]['AddressLine2'].",";} ?>
                <?php echo $PeopleDetails[0]['City']."," ?> <?php echo $PeopleDetails[0]['State']."," ?> <?php echo $PeopleDetails[0]['Zip'] ?> </div>
            </div>
            
            <!--Start Phone-->
            <?php if(isset($PeoplePhoneData) && is_array($PeoplePhoneData) && count($PeoplePhoneData)>0 && isset($PeoplePhoneData[0]['phoneID'])) { ?>
            <div class="top-margin clearfix col-md-50 col-sm-50 col-xs-100">
              <label class="col-md-100 full_label">Phone :</label>
              <?php
if(!empty($PeoplePhoneData[0]['phoneID'])){
$i=1;
$countnum=''; 
foreach($PeoplePhoneData as $phone_num){
?>
              <div id="phone_<?php echo $i ?>" class="clas_colrmd col-md-100"> (<?php echo $phone_num['AreaCode'] ?>)-<?php echo $phone_num['Number'] ?> ,
                <input type="hidden" id="phonetype<?php echo $i ?>" name="phonetype[<?php echo $i ?>]" value="<?php echo $phone_num['PhoneType'] ?>">
                <?php echo $phone_num['PhoneType'] ?> </div>
              <?php
$countnum = $i;
$i++; } $countnum = $countnum+1; 
} ?>
            </div>
            <?php } ?>
            <!--End Phone-->
            <div class="top-margin clearfix col-md-50 col-sm-50 col-xs-100">
              <label class="col-md-100 full_label">Social Security Number: </label>
              <div class=" col-md-100"> <?php echo $PeopleDetails[0]['SocialSecurityNumber'] ?></div>
            </div>
            <div class="top-margin clearfix col-md-50 col-sm-50 col-xs-100">
              <label class="col-md-100 full_label">Driver’s License Number: </label>
              <?php echo $PeopleDetails[0]['DriverLicenseNumber'] ?></div>
            <div class="top-margin clearfix col-xs-100">
              <label class="col-md-100 full_label">Note:</label>
              <div class=" col-md-100"> <?php echo $PeopleDetails[0]['Note'] ?> </div>
            </div>
          </div>
          <!--end first col--> 
          <!--second col-->
          <div class="col-md-50 col-sm-50 col-xs-100 top-margin small_row_release">
            <?php if(isset($PeopleDetails[0]['salespersonID']) && $PeopleDetails[0]['salespersonID'] != '' ){
$displaytype = "style='display:block;'";
}else{ 
$displaytype = "style='display:block;'";					                  
}	
?>
            <div class="row" id="commission_div" <?php echo $displaytype; ?>>
              <div class="col-md-100 zsecondsection margin-top-40">
                <h3 class="title-sub-head text-center">Commission</h3>
                <div class="top-margin clearfix col-md-50 col-sm-50 col-xs-100">
                  <label class="col-md-100 full_label">Commission on Profit </label>
                  <div class="col-md-100">
                    <?php if($PeopleDetails[0]['CommissionOnProfit']) { echo $PeopleDetails[0]['CommissionOnProfit']; } else { echo '0.00';} ?>
                    % </div>
                </div>
                <div class="top-margin clearfix col-md-50 col-sm-50 col-xs-100">
                  <label class="col-md-100 full_label">Commission on Gross </label>
                  <div class="col-md-100">
                    <?php if($PeopleDetails[0]['CommissionOnGross']) { echo $PeopleDetails[0]['CommissionOnGross']; } else { echo '0.00';} ?>
                    %</div>
                </div>
                <div class="top-margin clearfix col-md-50 col-sm-50 col-xs-100">
                  <label class="col-md-100 full_label">Company Overhead </label>
                  <div class="col-md-100">
                    <?php if($PeopleDetails[0]['OverheadCosts']) { echo $PeopleDetails[0]['OverheadCosts']; } else { echo '0.00';} ?>
                    %</div>
                </div>
                <div class="top-margin clearfix col-md-50 col-sm-50 col-xs-100">
                  <label class="col-md-100 full_label">Draw on Client Payments </label>
                  <div class="col-md-100">
                    <?php if($PeopleDetails[0]['DrawOnClientPayments']) { echo $PeopleDetails[0]['DrawOnClientPayments']; } else { echo '0.00';} ?>
                    %</div>
                </div>
                <div class="top-margin clearfix col-md-50 col-sm-50 col-xs-100">
                  <label class="col-md-100 full_label">Draw on Contract Amount </label>
                  <div class="col-md-100">
                    <?php if($PeopleDetails[0]['DrawOnContractAmount']) { echo $PeopleDetails[0]['DrawOnContractAmount']; } else { echo '0.00';} ?>
                    %</div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!--end second col--> 
      </div>
    </div>
    <hr>
    <div class="clearfix rowsep">&nbsp;</div>
    <div class="row">
      <div class="col-lg-100 text-center">
        <?php  if(check_privileges('Edit-People')==true){ ?>
        <a href="<?php echo site_url('edit-people/'.$PeopleDetails[0]['PersonID']);?>" class="btn greenbtn">Edit</a>
        <?php } ?>
        <button class="btn redbtn" type="button" >Back</button>
      </div>
    </div>
    </form>
  </div>
</div>
<div class="clearfix rowsep">&nbsp;</div>
