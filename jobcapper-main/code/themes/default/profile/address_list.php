<div class="JobCrapperContactDetail">

  <h3 class="subtitle">Address</h3>

  <div class="greybg JobCrapperPhoneDetails ">

    <div class="clearfix">

      <div class="col-md-100 col-xs-100">

        <div id="address_msg">

          <?php

                                 if(!empty($PersonAddresses)){

                                 $countnumaddi=0;

                                $j=$countnumaddi;

                                     foreach($PersonAddresses as $person_add){

                                 //echo '<pre>';print_r($person_add);?>

          <div id="add_<?php echo $countnumaddi ?>" class="clas_colrmd col-md-100 PhoneNumberOuter">

            <input type="hidden" id="address_id<?php echo $j ?>" name="address_id[<?php echo $j ?>]" value="<?php echo $person_add['AddressID'] ?>">

            <div class="col-md-20 PhoneNumber">

              <input type="hidden" id="addressline1<?php echo $j ?>" name="addressline1[<?php echo $j ?>]" value="<?php echo $person_add['AddressLine1'] ?>">

              <?php echo $person_add['AddressLine1'] ?></div>

            <div class=" col-md-20 PhoneNumber">

              <input type="hidden" id="cities<?php echo $j ?>" name="cities[<?php echo $j ?>]" value="<?php echo $person_add['City'] ?>">

              <?php echo $person_add['City'] ?></div>

            <div class="col-md-10 PhoneNumber">

              <input type="hidden" id="states<?php echo $j ?>" name="states[<?php echo $j ?>]" value="<?php echo $person_add['State'] ?>">

              <?php echo $person_add['State'] ?></div>

            <div class="col-md-45">

              <div class="col-md-30 PhoneNumber">

                <input type="hidden" id="zipcode<?php echo $j ?>" name="zipcode[<?php echo $j ?>]" value="<?php echo $person_add['Zip'] ?>">

                <?php echo $person_add['Zip'] ?></div>

              <div class="col-md-50 PhoneNumber">

                <input type="hidden" id="addresstype<?php echo $j ?>" name="addresstype[<?php echo $j ?>]" value="<?php echo $person_add['AddressType'] ?>">

                <?php echo $person_add['AddressType'] ?></div>

                

              <div class="col-md-20 AddressListButtons PhoneNumber"><a class="fa fa-edit table_ico yellow_ico" id="edit_<?php echo $j ?>" href="javascript:void(0)" onclick="edit_add(<?php echo $j ?>)" ></a> <a id="deladdress_<?php echo $j ?>" class="fa fa-close table_ico red_ico" href="javascript:void(0)" onclick="remove_add(<?php echo $j ?>)"></a></div>

            </div>

          </div>

          <?php 

                                 $countnumaddi++;

                                 

                                  } } 

                                 

                                 // echo '<pre>';print_r($countnum);die;

                                 

                                 ?>

        </div>

      </div>

    </div>

	<script>

$(function() {

$('.btn_addAddressField').parent().hide();

if($('#address_msg').find('.PhoneNumberOuter').length==0){

	$('.btn_addAddressField').parent().show();

}

 $(".btn_addAddressField").click(function(){

        $(".AddNewAddressDetail").toggle();

    });



})



</script>

	<div class="addPhoneTextMain"><a class="btn_addAddressField" href="javascript:void(0)"><i class="fa fa-plus addIcon-expndField"></i> Add Address</a></div>

	<div class="AddNewAddressDetail" style="display:none;">

    <div class="row">

      <div class="col-md-23">

        <div class="top-margin clearfix">

          <div class="row"> <div class="slider_content_row_2">

            <label class="col-md-100">Add New Address:</label>

            <div class="col-md-100">

             <div class="slider_txtfield"> <input type="text" class="form-control" name="address_line1" id="address_line1" onkeyup="changeC('address_line1')"></div>

            </div>

          </div></div>

        </div>

      </div>

      <div class="col-md-23 col-md-offset-2">

        <div class="top-margin clearfix">

          <div class="row"> <div class="slider_content_row_2">

            <label class="col-md-100">City:</label>

            <div class="col-md-100">

            <div class="slider_txtfield">  <input type="text" class="form-control" name="city" id="city" onkeyup="changeC('city')"></div>

            </div>

          </div></div>

        </div>

      </div>

      <div class="col-md-24 col-md-offset-2">

        <div class="top-margin clearfix">

          <div class="row"> <div class="slider_content_row_2">

            <label class="col-md-100">State:</label>

            <div class="col-md-100">

             <div class="slider_txtfield"> <select name="state" id="state" class="form-control">

                <?php foreach($States as $state) { ?>

                <option value="<?php echo $state['state_code'];?>"><?php echo $state['state_code'];?></option>

                <?php } ?>

              </select></div>

            </div>

          </div></div>

        </div>

      </div>

      <div class="col-md-24 col-md-offset-2">

        <div class="top-margin clearfix">

          <div class="row"> <div class="slider_content_row_2">

            <label class="col-md-100">Zip:</label>

            <div class="col-md-100">

             <div class="slider_txtfield"> <input type="text" class="form-control" name="zip" id="zip" maxlength="12" onkeyup="changeC('zip')"></div>

            </div>

          </div></div>

        </div>

      </div>

    </div>

    <div class="row">

      <div class="col-md-23">

        <div class="top-margin clearfix">

          <div class="row"> <div class="slider_content_row_2">

            <label class="col-md-100">Type:</label>

            <div class="col-md-100">

            <div class="slider_txtfield">  <select name="address_type" id="address_type" class="form-control">

                <?php foreach($AddressTypes as $type) { ?>

                <option value="<?php echo $type['Name'];?>"><?php echo $type['Name'];?></option>

                <?php } ?>

              </select></div>

            </div>

          </div></div>

        </div>

      </div>

      <div class="col-md-23">

        <div class="top-margin clearfix">

          <div class="row"> <div class="slider_content_row_2">

            <label class="full_label hidden-xs">&nbsp;</label>

            <div class="col-md-100">

              <input type="hidden" name="addressID" id="addressID">

              <input type="hidden" id="countnumi" name="countnum" value="<?php echo @$countnumaddi?>">

              <input type="button" id="cancel_address" class="btn redbtn" value="Clear">

              <input type="button" id="address_submit" class="btn greenbtn" value="Save Address" onclick="address_save()">

            </div>

          </div></div>

        </div>

      </div>


    </div>

	

	</div>

	

	

    <div class="row">

      <div class="col-md-100">

       

      </div>

    </div>

	

  </div>

</div>

