<div class="greybg">
  <div class="top-margin clearfix">
    <label class="col-md-30">Phone Numbers:</label>
    <div class="col-md-70">
      <div id="msg">
        <?php
			if(!empty($UserPhoneData[0]['phoneID'])){

		$i=1;
		$countnum='';
		 foreach($UserPhoneData as $phone_num){
		?>
        <div id="phone_<?php echo $i ?>" class="clas_colrmd col-md-100">
          <input type="hidden" id="phoneid<?php echo $i ?>" name="phoneid[<?php echo $i ?>]" value="<?php echo $phone_num['phoneID'] ?>">
          <div class=" col-md-50 ">
            <input type="hidden" id="areacode<?php echo $i ?>" name="areacode[<?php echo $i ?>]" value="<?php echo $phone_num['AreaCode'] ?>">
            <input type="hidden" id="phonenumber<?php echo $i ?>" name="phonenumber[<?php echo $i ?>]" value="<?php echo $phone_num['Number'] ?>">
            (<?php echo $phone_num['AreaCode'] ?>)-<?php echo $phone_num['Number'] ?> </div>
          <div class="col-md-25">
            <input type="hidden" id="phonetype<?php echo $i ?>" name="phonetype[<?php echo $i ?>]" value="<?php echo $phone_num['PhoneType'] ?>">
            <?php echo $phone_num['PhoneType'] ?> </div>
          <div class=" col-md-25"><a class="btn btn-info btn-xs" href="javascript:void(0)" onclick="edit_phone(<?php echo $i ?>)">Edit</a> <a id="delphone_<?php echo $i ?>"" class="btn btn-danger btn-xs" href="javascript:void(0)" onclick="remove_rec(<?php echo $i ?>)">Delete</a> </div>
        </div>
        <?php 









									$countnum = $i; 









									$i++; } $countnum = $countnum+1; }  ?>
      </div>
    </div>
  </div>
  <div class="top-margin clearfix">
    <label class="col-md-30">Add New Phone:</label>
    <div class="col-md-35">
      <input type="text" id="phone_number" name="phone_number" maxlength="15" class="form-control">
    </div>
  </div>
  <div class="top-margin clearfix">
    <label class="col-md-30">Type:</label>
    <div class="col-md-35">
      <select name="phone_type" id="phone_type" class="form-control">
        <?php foreach($PhoneTypes as $type) { ?>
        <option value="<?php echo $type['Name'];?>"><?php echo $type['Name'];?></option>
        <?php } ?>
      </select>
    </div>
    <input type="hidden" id="countnum" name="countnum" value="1">
  </div>
  <div class="clearfix">
    <div class="col-md-30">
      <label class="col-md-20">&nbsp;</label>
    </div>
    <div class="col-md-35">
      <input type="hidden" name="phoneID" id="phoneID">
      <input type="button" id="submit_phone" class="btn btn-action redbtn" value="Save Phone" onclick="temp_save()">
      <input type="button" id="cancel_phone" class="btn btn-action blackbtn" value="Clear">
    </div>
  </div>
</div>
