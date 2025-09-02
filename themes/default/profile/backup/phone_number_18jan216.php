  <form name="account_settings" id="account_settings" method="post" action="<?php echo site_url('profile/update_user_phone/'.$personID);?>" enctype="multipart/form-data">
<div class="JobCrapperContactDetail">
  <h3 class="subtitle">Phone Numbers</h3>
  <div class="greybg JobCrapperPhoneDetails">
    <div class="clearfix">
      <div class="row">
        <div class="col-md-100">
          <div id="msg">
            <?php
			if(!empty($UserPhoneData[0]['phoneID'])){
			$i=1;
			$countnum='';
			 foreach($UserPhoneData as $phone_num){
		?>
            <div id="phone_<?php echo $i ?>" class="clas_colrmd col-md-100 PhoneNumberOuter">
              <input type="hidden" id="phoneid<?php echo $i ?>" name="phoneid[<?php echo $i ?>]" value="<?php echo $phone_num['phoneID'] ?>">
              <div class=" col-md-35 PhoneNumber">
                <input type="hidden" id="areacode<?php echo $i ?>" name="areacode[<?php echo $i ?>]" value="<?php echo $phone_num['AreaCode'] ?>">
                <input type="hidden" id="phonenumber<?php echo $i ?>" name="phonenumber[<?php echo $i ?>]" value="<?php echo $phone_num['Number'] ?>">
                (<?php echo $phone_num['AreaCode'] ?>)-<?php echo $phone_num['Number'] ?> </div>
              <div class="col-md-50 PhoneNumber">
                <input type="hidden" id="phonetype<?php echo $i ?>" name="phonetype[<?php echo $i ?>]" value="<?php echo $phone_num['PhoneType'] ?>">
                <?php echo $phone_num['PhoneType'] ?> </div>
              <div class=" col-md-15 PhoneNumber"> <a class="btn btn-info btn-xs" href="javascript:void(0)" onclick="edit_phone(<?php echo $i ?>)">Edit</a> <a id="delphone_<?php echo $i ?>"" class="btn btn-danger btn-xs" href="javascript:void(0)" onclick="remove_rec(<?php echo $i ?>)">Delete</a> </div>
            </div>
            <?php 

$countnum = $i; 
$i++; } $countnum = $countnum+1; }  ?>
          </div>
        </div>
      </div>
    </div>
    <div class="AddNewPhoneDetail">
      <div class="row">
        <div class="row">
          <div class="col-md-23">
            <div class="clearfix top-margin">
              <label class="col-md-100">Add New Phone:</label>
              <div class="col-md-100">
                <input type="text" id="phone_number" name="phone_number" maxlength="15" class="form-control">
              </div>
            </div>
          </div>
          <div class="col-md-23 col-md-offset-2">
            <div class="clearfix top-margin">
              <label class="col-md-100">Type:</label>
              <div class="col-md-100">
                <select name="phone_type" id="phone_type" class="form-control">
                  <?php 
				  $countnumi=0;
				  foreach($PhoneTypes as $type) { ?>
                  <option value="<?php echo $type['Name'];?>"><?php echo $type['Name'];?></option>
                  <?php 
				  $countnumi++;
				  } ?>
                </select>
              </div>
              <input type="hidden" id="countnum" name="countnum" value="<?php echo @$countnumi?>">
            </div>
          </div>
        </div>
      </div>
      <div class="PhoneDetailButtons bottom_btn">
        <div class="clearfix PhoneDetailButtonsInner">
          <input type="hidden" name="phoneID" id="phoneID">
          <input type="button" id="cancel_phone" class="btn btn-action blackbtn" value="Clear">
          <input type="button" id="submit_phone" class="btn btn-action redbtn" value="Save Phone" onclick="temp_save()">
        </div>
      </div>
				<div class="col-md-100 text-right bottom_btn">
                  <input class="btn custom_btn" type="submit" value="Update Info">
                </div>
    </div>
  </div>
</div>
</form>
