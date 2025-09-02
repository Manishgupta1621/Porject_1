<div class="JobCrapperContactDetail">

  <h3 class="subtitle">Phone Numbers</h3>

  <div class="greybg JobCrapperPhoneDetails">

    <div class="clearfix">

      <div class="row">

        <div class="col-md-100 col-xs-100">

          <div id="msg" class="profile-phone-number-main-page">

            <?php

			if(!empty($UserPhoneData[0]['phoneID'])){

			$i=1;

			$countnum='';

			 foreach($UserPhoneData as $phone_num){

		?>

            <div id="phone_<?php echo $i ?>" class="clas_colrmd col-md-100 PhoneNumberOuter">

              <input type="hidden" id="phoneid<?php echo $i ?>" name="phoneid[<?php echo $i ?>]" value="<?php echo $phone_num['phoneID'] ?>">

              <div class=" col-md-4 PhoneNumber first">

                <?php 

				//make phone as primary

				if($phone_num['phoneID']==$primaryAddressPhone){ ?>

                <img src="<?php echo base_url()?>themes/default/cards/images/fav_active.png"/>

                <?php } ?>

              </div>

              <div class=" col-md-31 PhoneNumber">

                <input type="hidden" id="areacode<?php echo $i ?>" name="areacode[<?php echo $i ?>]" value="<?php echo $phone_num['AreaCode'] ?>">

                <input type="hidden" id="phonenumber<?php echo $i ?>" name="phonenumber[<?php echo $i ?>]" value="<?php echo $phone_num['Number'] ?>">

                (<?php echo $phone_num['AreaCode'] ?>)-<?php echo $phone_num['Number'] ?> </div>

              <div class="col-md-40 PhoneNumber">

                <input type="hidden" id="phonetype<?php echo $i ?>" name="phonetype[<?php echo $i ?>]" value="<?php echo $phone_num['PhoneType'] ?>">

                <?php echo $phone_num['PhoneType'] ?> </div>

              <div class=" col-md-25 PhoneNumber last"> <a class="fa fa-edit table_ico yellow_ico" href="javascript:void(0)" onclick="edit_phone(<?php echo $i ?>)"></a> <a id="delphone_<?php echo $i ?>" class="fa fa-close table_ico red_ico" href="javascript:void(0)" onclick="remove_rec(<?php echo $i ?>)"></a> <a id="" class="btn_prime" href="javascript:void(0)" onclick="makePrimaryPhone(<?php echo $phone_num['phoneID'] ?>)">Make Primary</a> </div>

            </div>

            <?php 



$countnum = $i; 

$i++; } $countnum = $countnum+1; }  ?>

          </div>

        </div>

      </div>

    </div>

    <script>

$(function() {

 $(".btn_addPhoneField").click(function(){

        $(".AddNewPhoneDetail").toggle();

    });



})



</script>

    <div class="addPhoneTextMain"><a class="btn_addPhoneField" href="javascript:void(0)"><i class="fa fa-plus addIcon-expndField"></i> Add Phone</a></div>

    <div class="AddNewPhoneDetail" style="display:none;">

      <div class="row">

        <div class="row">

          <div class="col-md-23">

            <div class="clearfix top-margin"> <div class="slider_content_row_2">

              <label class="col-md-100">Add New Phone:</label>

              <div class="col-md-100">

                <div class="slider_txtfield"><input type="text" id="phone_number" name="phone_number" maxlength="15" class="form-control"></div>

              </div>

            </div></div>

          </div>

          <div class="col-md-23 col-md-offset-2">

            <div class="clearfix top-margin"> <div class="slider_content_row_2">

              <label class="col-md-100">Type:</label>

              <div class="col-md-100">

               <div class="slider_txtfield"> <select name="phone_type" id="phone_type" class="form-control">

                  <?php 

				  $countnumi=0;

				  foreach($PhoneTypes as $type) { ?>

                  <option value="<?php echo $type['Name'];?>"><?php echo $type['Name'];?></option>

                  <?php 

				  $countnumi++;

				  } ?>

                </select></div>

              </div>

              <input type="hidden" id="countnum" name="countnum" value="<?php echo @$countnumi?>">

            </div></div>

          </div>


          <div class="col-md-23 col-md-offset-2">

            <div class="clearfix top-margin"> <div class="slider_content_row_2">

              <label class="col-md-100 hidden-xs">&nbsp;</label>

              <div class="col-md-100">

               <div class="clearfix PhoneDetailButtonsInner">

              

              <input type="hidden" name="phoneID" id="phoneID">

              <input type="button" id="cancel_phone" class="btn redbtn" value="Clear">

              <input type="button" id="submit_phone" class="btn greenbtn" value="Save Phone" onclick="temp_save()">

            </div>

              </div>

              <input type="hidden" id="countnum" name="countnum" value="<?php echo @$countnumi?>">

            </div></div>

          </div>

        </div>

      </div>

    </div>

  </div>

</div>

