<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskedinput.min.js" type="text/javascript"></script>
<script type="text/javascript">
$(function(){        
$(".phone_number").mask("(999)-999-9999");        
});</script>

<div class="modal-body">
  <?php

  $CI =& get_instance();
  ;


  $currentClass = $CI->uri->segment(1);  // Assuming the class is the first segment in the URI
  $currentMethod = $CI->uri->segment(2);
  
 if($currentClass !='jobpayment' && $currentMethod !=='add')
 { ?>
  <form role="form"  method='POST' id="form-quick-add-person">
    <?php } ?>
    <input type="hidden"  name="PeopleType" id="PeopleType" >
    <div class="row">
      <div class="form-group col-md-50">
        <div class="slider_content_row_2">
          <label>First Name <span class="color-red">*</span> </label>
          <div class="slider_txtfield">
            <input type="text" class="form-control" name="FirstName" id="FirstName" placeholder="First Name" >
          </div>
          <div class="help-block with-errors"></div>
        </div>
      </div>
      <div class="form-group col-md-50">
        <div class="slider_content_row_2">
          <label>Last Name<span class="color-red">*</span></label>
          <div class="slider_txtfield">
            <input type="text" class="form-control" id="LastName"  name="LastName" placeholder="Last Name" >
          </div>
          <div class="help-block with-errors"></div>
        </div>
      </div>
      <div class="form-group col-md-50">
        <div class="slider_content_row_2">
          <label>Email Address</label>
          <div class="slider_txtfield">
            <input type="text" class="form-control" id="EmailAddress"  name="EmailAddress" placeholder="Email Address" >
          </div>
          <div class="help-block with-errors"></div>
        </div>
      </div>
      <div class="form-group col-md-50" id="Modal_InsuranceCompany" style="display:none">
        <div class="slider_content_row_2">
          <label>Insurance Company</label>
          <div class="slider_txtfield">
            <select class="form-control" name="InsuranceCompany" id="InsuranceCompany" >
              <?php foreach($InsuranceCompanies as $record) {    $selectedInsuranceCompanies = '';    if($record['ID']==3) {$selectedInsuranceCompanies = 'selected="selected"';  }    ?>
              <option value="<?php echo $record['ID'];?>" <?php echo $selectedInsuranceCompanies ;?> ><?php echo $record['Name'];?></option>
              <?php } ?>
            </select>
          </div>
          <div class="help-block with-errors"></div>
        </div>
      </div>
      <div class="form-group col-md-50">
        <div class="slider_content_row_2">
          <label>Address Line 1 </label>
          <div class="slider_txtfield">
            <input type="text" class="form-control" id="Address1" name="Address1" placeholder="Address Line 1" >
          </div>
          <div class="help-block with-errors"></div>
        </div>
      </div>
      <div class="form-group col-md-50">
        <div class="slider_content_row_2">
          <label>Address Line 2 </label>
          <div class="slider_txtfield">
            <input type="text" class="form-control" id="Address2" Name="Address2" placeholder="Address Line 2" >
          </div>
          <div class="help-block with-errors"></div>
        </div>
      </div>
      <div class="form-group col-md-50">
        <div class="slider_content_row_2">
          <label>City </label>
          <div class="slider_txtfield">
            <input type="text" class="form-control" id="City" name="City" placeholder="City" >
          </div>
          <div class="help-block with-errors"></div>
        </div>
      </div>
      <div class="form-group col-md-50">
        <div class="slider_content_row_2">
          <label>State </label>
          <div class="slider_txtfield">
            <select name="State" id="State" class="form-control">
              <?php foreach($States as $state) { ?>
              <option value="<?php echo $state['state_code'];?>"<?php if(@$_POST['State'] == $state['state_code']){ echo 'selected';} ?>><?php echo $state['state_code'];?></option>
              <?php } ?>
            </select>
          </div>
        </div>
      </div>
      <div class="clear"></div>
      <div class="form-group col-md-50">
        <div class="slider_content_row_2">
          <label>Zip </label>
          <div class="slider_txtfield">
            <input type="text" class="form-control" id="Zip" name="Zip" placeholder="Zip Code" >
          </div>
        </div>
      </div>
      <div class="form-group col-md-50">
        <div class="slider_content_row_2">
          <label>Phone Number </label>
          <div class="slider_txtfield">
            <input type="text" class="form-control phone_number" id="person_phone_number" placeholder="Phone Number" name="person_phone_number">
          </div>
        </div>
      </div>
      <div class="clear"></div>
      <div class="col-md-100 zsecondsection margin-top-40" id="Person-Commission-Option">
        <h3 class="">Commission Options</h3>
        <div class="assignRoleMain clearfix">
          <div class="col-md-100 col-sm-100 col-xs-100 assignMrgnTop">
            <h3>Sales Person</h3>
            <div class="assignOuter">
              <label class="labelCommsion fleft"> Commission on Profit </label>
              <div class="dataCommsion fleft">
                <div class="col-md-50">
                  <div class="slider_content_row_2">
                    <label class="fleft col-md-100 small_label"><strong>Percentage: </strong></label>
                    <div class="slider_txtfield">
                      <input type="text" class="form-control perMask" value="<?php echo $companyPaymentSettings['CommissionOnProfit'];?> %" name="CommissionOnProfit">
                    </div>
                  </div>
                </div>
                <div class="col-md-50">
                  <div class="slider_content_row_2">
                    <label class="fleft col-md-100 small_label"><strong>Flat: </strong></label>
                    <div class="slider_txtfield">
                      <input type="text" class="form-control curMask" value="$<?php echo $companyPaymentSettings['FlatCommOnProfit'];?>" name="FlatCommOnProfit">
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="assignOuter">
              <label class="labelCommsion fleft"> Commission on Gross </label>
              <div class="dataCommsion fleft">
                <div class="col-md-50">
                  <div class="slider_content_row_2">
                    <label class="fleft col-md-100 small_label"><strong>Percentage: </strong></label>
                    <div class="slider_txtfield">
                      <input type="text" class="form-control perMask" value="<?php echo $companyPaymentSettings['CommissionOnGross'];?> %" name="CommissionOnGross">
                    </div>
                  </div>
                </div>
                <div class="col-md-50">
                  <div class="slider_content_row_2">
                    <label class="fleft col-md-100 small_label"><strong>Flat: </strong></label>
                    <div class="slider_txtfield">
                      <input type="text" class="form-control curMask" value="$<?php echo $companyPaymentSettings['FlatCommOnGross'];?>" name="FlatCommOnGross">
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="assignOuter">
              <label class="labelCommsion fleft"> Company Overhead </label>
              <div class="dataCommsion fleft">
                <div class="col-md-50">
                  <div class="slider_content_row_2">
                    <label class="fleft col-md-100 small_label"><strong>Percentage: </strong></label>
                    <div class="slider_txtfield">
                      <input type="text" class="form-control perMask" value="<?php echo $companyPaymentSettings['OverheadCosts'];?> %" name="OverheadCosts">
                    </div>
                  </div>
                </div>
                <div class="col-md-50">
                  <div class="slider_content_row_2">
                    <label class="fleft col-md-100 small_label"><strong>Flat: </strong></label>
                    <div class="slider_txtfield">
                      <input type="text" class="form-control curMask" value="$<?php echo $companyPaymentSettings['FlatOverheadCosts'];?>" name="FlatOverheadCosts">
                      <input type="hidden" class="perMask" value="<?php echo $companyPaymentSettings['ManagementFee'];?>" name="ManagementFee">
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="assignOuter">
              <label class="labelCommsion fleft"> Draw on Client Payments </label>
              <div class="dataCommsion fleft">
                <div class="col-md-50">
                  <div class="slider_content_row_2">
                    <label class="fleft col-md-100 small_label"><strong>Percentage: </strong></label>
                    <div class="slider_txtfield">
                      <input type="text" class="form-control perMask" value="<?php echo $companyPaymentSettings['DrawOnClientPayments'];?> %" name="DrawOnClientPayments">
                    </div>
                  </div>
                </div>
                <div class="col-md-50">
                  <div class="slider_content_row_2">
                    <label class="fleft col-md-100 small_label"><strong>Flat: </strong></label>
                    <div class="slider_txtfield">
                      <input type="text" class="form-control curMask" value="$<?php echo $companyPaymentSettings['FlatDrawOnClientPayments'];?>" name="FlatDrawOnClientPayments">
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="assignOuter">
              <label class="labelCommsion fleft"> Draw on Contract Amount </label>
              <div class="dataCommsion fleft">
                <div class="col-md-50">
                  <div class="slider_content_row_2">
                    <label class="fleft col-md-100 small_label"><strong>Percentage: </strong></label>
                    <div class="slider_txtfield">
                      <input type="text" class="form-control perMask" value="<?php echo $companyPaymentSettings['DrawOnContractAmount'];?> %" name="DrawOnContractAmount">
                    </div>
                  </div>
                </div>
                <div class="col-md-50">
                  <div class="slider_content_row_2">
                    <label class="fleft col-md-100 small_label"><strong>Flat: </strong></label>
                    <div class="slider_txtfield">
                      <input type="text" class="form-control curMask" value="$<?php echo $companyPaymentSettings['FlatDrawOnContractAmount'];?>" name="FlatDrawOnContractAmount">
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <input type="hidden" id="addtype" name="addtype" value="">
    <?php 
           if($currentClass !='jobpayment' && $currentMethod !=='add')
 { ?>
  </form>
  <?php } ?>
</div>
