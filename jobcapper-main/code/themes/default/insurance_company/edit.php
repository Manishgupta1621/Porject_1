<?php include('insCompanyJS.php');?>
<script src="<?php echo SITE_THEME;?>default/assets/js/1.10.2jquery.min.js" type="text/javascript"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskedinput.min.js" type="text/javascript"></script><!-- just necessary for syntax highlight -->
<script type="text/javascript">
$(function(){
$(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});
$("#phone_number").mask("(999)-999-9999");
$("#people_type1").prop("disabled", true);
});

</script>

<div id="add_venderpage">
  <div class="container"> 
    <!--Add People-->
    <div class="col-md-100">
      <hr>
      <form name="editPeople" id="editPeople" method="post" action="<?php echo site_url('edit-insurance-company/'.$InsCompanyDetail[0]['InsCompanyID']) ?>">
        <div class="row">
          <h3 class="title"> <?php echo $title; ?></h3>
          <div class="col-md-100 margin-top-30"> 
            <!--first col-->
            <div class="col-md-50">
              <input type="hidden" name="addressID" value="<?php echo $InsCompanyDetail[0]['addressID'] ?>">
              <div class="form-group col-md-33"><div class="slider_content_row_2">
                <label class="control-label">Name : <span class="text-danger">*</span></label>
                <div class="slider_txtfield"><input type="text" name="name" id="name" maxlength = "100" class="form-control" value="<?php if($this->input->post('name')) { echo $this->input->post('name'); } else { echo $InsCompanyDetail[0]['Name']; }?>"></div>
                <?php echo form_error('name','<p class="error">','</p>');?></div></div>
              <div class="form-group col-md-33"><div class="slider_content_row_2">
                <label class="control-label">Email Address: </label>
               <div class="slider_txtfield"> <input type="text" name="emailaddress" id ="emailaddress" maxlength = "100" class="form-control" value="<?php if($this->input->post('emailaddress')) { echo $this->input->post('emailaddress'); } else {  echo $InsCompanyDetail[0]['EmailAddress'];}  ?>"></div>
                <?php echo form_error('emailaddress','<p class="error">','</p>');?> </div></div>
              <div class="form-group col-md-33"><div class="slider_content_row_2">
                <label class="control-label">Address Line 1:</label>
               <div class="slider_txtfield"> <input type="text" maxlength = "100" name="address1" class="form-control" value="<?php if($this->input->post('address1')) { echo $this->input->post('address1'); } else {  echo $InsCompanyDetail[0]['AddressLine1']; } ?>"></div>
                <?php echo form_error('address1','<p class="error">','</p>');?> </div></div>
              <div class="form-group col-md-33"><div class="slider_content_row_2">
                <label class="control-label">Address Line 2:</label>
                <div class="slider_txtfield"><input type="text" maxlength = "100" name="address2" class="form-control" value= "<?php if($this->input->post('address2')) { echo $this->input->post('address2'); } else {  echo $InsCompanyDetail[0]['AddressLine2']; } ?>"></div>
                <?php echo form_error('address2','<p class="error">','</p>');?> </div></div>
              <div class="form-group col-md-33"><div class="slider_content_row_2">
                <label class="control-label">City:</label>
              <div class="slider_txtfield">  <input type="text" name="city" maxlength = "100" class="form-control" value="<?php  if($this->input->post('city')) { echo $this->input->post('city'); } else {  echo $InsCompanyDetail[0]['City'];} ?>"></div>
                <?php echo form_error('city','<p class="error">','</p>');?> </div></div>
              <div class="form-group col-md-33"><div class="slider_content_row_2">
                <label class="control-label">State:</label>
               <div class="slider_txtfield"> <select class="form-control" name="state">
                  <?php foreach($States as $state) { ?>
                  <option value="<?php echo $state['state_code'];?>"<?php if($state['state_code'] == $InsCompanyDetail[0]['State']){ echo 'selected';} ?>><?php echo $state['state_code'];?></option>
                  <?php } ?>
                </select></div>
              </div></div>
              <div class="form-group col-md-33"><div class="slider_content_row_2">
                <label class="control-label">Zip:</label>
               <div class="slider_txtfield"> <input type="text" class="form-control" name="zipcode" id="zipcode" maxlength = "5" value="<?php if($this->input->post('zipcode')) { echo $this->input->post('zipcode'); } else {  echo $InsCompanyDetail[0]['Zip'];}  ?>"  ></div>
                <?php echo form_error('zipcode','<p class="error">','</p>');?> </div></div>
            </div>
            <!--end first col--> 
            <!--second col-->
            <div class="col-md-50"> 
              
              <!--Start Phone-->
              <div class="clearfix">
                <div class="greybg">
                  <div id="msg">
                    <?php
if(!empty($InsCompanyPhoneData[0]['phoneID'])){
$i=1;
$countnum=''; 
foreach($InsCompanyPhoneData as $phone_num){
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
                      <div class=" col-md-25"> <a class="fa fa-edit table_ico yellow_ico" href="javascript:void(0)" onclick="edit_phone(<?php echo $i ?>)"></a> <a id="delphone_<?php echo $i ?>" class="fa fa-close table_ico red_ico deleteAction" href="javascript:void(0)" onclick="remove_rec(<?php echo $i ?>)"></a> </div>
                    </div>
                    <?php
$countnum = $i;
$i++; } $countnum = $countnum+1; 
} ?>
                  </div>
                  <div class="row">
                    <div id="err_ph" style="display:none;">Please enter Phone number</div>
                    <div class="form-group col-md-33"><div class="slider_content_row_2">
                      <label class="control-label">Phone:</label>
                      <div class="slider_txtfield"><input type="text" id="phone_number" name="phone_number" class="form-control"></div>
                    </div></div>
                    <div class="form-group col-md-33"><div class="slider_content_row_2">
                      <label class="control-label">Type:</label>
                     <div class="slider_txtfield"> <select name="phone_type" id="phone_type" class="form-control">
                        <?php foreach($PhoneTypes as $type) { ?>
                        <option value="<?php echo $type['Name'];?>"><?php echo $type['Name'];?></option>
                        <?php } ?>
                      </select></div>
                      <input type="hidden" id="countnum" name="countnum" value="<?php echo isset($countnum)?$countnum:1; ?>">
                    </div></div>
                    <div class="form-group col-md-33">
                      <div class=" col-md-100">
                        <label class="col-md-20">&nbsp;</label>
                      </div>
                      <input type="hidden" name="phoneID" id="phoneID">
                      <input type="button" id="submit_phone" class="btn btn-action greenbtn" value="Save" onclick="temp_save()" >
                      <input type="button" id="cancel_phone" class="btn btn-action redbtn" value="Cancel" >
                    </div>
                  </div>
                </div>
              </div>
              <!--End Phone--> 
              
            </div>
            <!--end second col--> 
          </div>
        </div>
        <hr>
        <div class="clearfix rowsep">&nbsp;</div>
        <div class="row">
          <div class="col-lg-100 text-center">
            <button class="btn smallbtn btn-action greenbtn" type="submit" onclick="return checkvalid();">Save</button>
            <button class="btn smallbtn btn-action redbtn" type="button" onclick="window.location.href='<?php echo site_url('insurance-company-management');?>'">Cancel</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
<!--Add People END/-->
</div>
<div class="container text-center"> </div>
</div>
