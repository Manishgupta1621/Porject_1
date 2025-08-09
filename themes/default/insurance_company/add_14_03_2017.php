<?php include('insCompanyJS.php');?>
<script src="<?php echo SITE_THEME;?>default/assets/js/1.10.2jquery.min.js" type="text/javascript"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskedinput.min.js" type="text/javascript"></script>
<script type="text/javascript">
$(function(){
$(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});
$("#phone_number").mask("(999)-999-9999");
$("#InsuranceCompany").hide();
$("#Installer").hide();  
});

</script>

<div id="add_venderpage">
  <div class="container"> 
    <!--Add People-->
    <div class="col-md-100">
      <hr>
      <?php
// echo validation_errors('<p class="error">');
// echo '<p class="succeess">' .$this->session->flashdata('success_msg').'</p>';
?>
      <form name="addPeople" id="addPeople" method="post" action="<?php echo site_url('add-insurance-company')?>">
        <div class="row">
          <h3 class="title margin-bottom-40"><?php echo $title; ?></h3>
          <div class="col-md-100"> 
            <!--first col-->
            <div class="col-md-50">
              <div class="form-group col-md-33"><div class="slider_content_row_2">
                <label class="control-label">Name: <span class="text-danger">*</span></label>
               <div class="slider_txtfield"> <input type="text" name="name" id="name" maxlength = "100" class="form-control" value="<?php echo @$_POST['name'] ?>"></div>
                <?php echo form_error('name','<p class="error">','</p>');?> </div></div>
              <div class="form-group col-md-33"><div class="slider_content_row_2">
                <label class="control-label">Email Address: <span class="text-danger">*</span></label>
                <div class="slider_txtfield"><input type="text" name="emailaddress" id="emailaddress" maxlength = "100" class="form-control" value="<?php echo @$_POST['emailaddress'] ?>"></div>
                <?php echo form_error('emailaddress','<p class="error">','</p>');?> </div></div>
              <div class="form-group col-md-33"><div class="slider_content_row_2">
                <label class="control-label">Address Line 1:</label>
               <div class="slider_txtfield"> <input type="text" maxlength = "100" name="address1" class="form-control" value="<?php echo @$_POST['address1'] ?>"></div>
                <?php echo form_error('address1','<p class="error">','</p>');?> </div></div>
              <div class="form-group col-md-33"><div class="slider_content_row_2">
                <label class="control-label">Address Line 2:</label>
               <div class="slider_txtfield"> <input type="text" maxlength = "100" name="address2" class="form-control" value= "<?php echo @$_POST['address2'] ?>"></div>
                <?php echo form_error('address2','<p class="error">','</p>');?> </div></div>
              <div class="form-group col-md-33"><div class="slider_content_row_2">
                <label class="control-label">City:</label>
               <div class="slider_txtfield"> <input type="text" name="city" maxlength = "100" class="form-control" value="<?php echo @$_POST['city'] ?>"></div>
                <?php echo form_error('city','<p class="error">','</p>');?> </div></div>
              <div class="form-group col-md-33"><div class="slider_content_row_2">
                <label class="control-label">State:</label>
               <div class="slider_txtfield"> <select class="form-control" name="state">
                  <?php foreach($States as $state) { ?>
                  <option value="<?php echo $state['state_code'];?>"<?php if(@$_POST['state'] == $state['state_code']){ echo 'selected';} ?>><?php echo $state['state_code'];?></option>
                  <?php } ?>
                </select></div>
              </div></div>
              <div class="form-group col-md-33"><div class="slider_content_row_2">
                <label class="control-label">Zip:</label>
              <div class="slider_txtfield">  <input type="text" class="form-control" name="zipcode" id="zipcode"  maxlength = "5" value="<?php echo @$_POST['zipcode'] ?>" ></div>
                <?php echo form_error('zipcode','<p class="error">','</p>');?> </div></div>
            </div>
            <!--end first col--> 
            <!--second col-->
            <div class="col-md-50"> 
              
              <!--start phone-->
              <div class="clearfix">
                <div class="greybg">
                  <div class="row">
                    <div id="msg"></div>
                  </div>
                  <div class="row">
                    <div id="err_ph" style="display:none;">Please enter Phone number</div>
                    <div class="form-group col-md-33"><div class="slider_content_row_2">
                      <label class="control-label">Phone:</label>
                     <div class="slider_txtfield"> <input type="text" id="phone_number" name="phone_number" class="form-control"></div>
                    </div></div>
                    <div class="form-group col-md-33"><div class="slider_content_row_2">
                      <label class="control-label">Type:</label>
                     <div class="slider_txtfield"> <select name="phone_type" id="phone_type" class="form-control">
                        <?php foreach($PhoneTypes as $type) { ?>
                        <option value="<?php echo $type['Name'];?>"><?php echo $type['Name'];?></option>
                        <?php } ?>
                      </select></div>
                      <input type="hidden" id="countnum" name="countnum" value="1"></div>
                    </div>
                    <div class="form-group col-md-33">
                      <div class="col-md-100">
                        <label class="">&nbsp;</label>
                      </div>
                      <input type="hidden" name="phoneID" id="phoneID">
                      <input type="button" id="submit_phone" class="btn btn-action greenbtn" value="Save Phone" onclick="temp_save()" >
                      <input type="button" id="cancel_phone" class="btn btn-action redbtn" value="Clear" >
                    </div>
                  </div>
                </div>
              </div>
              <!--end phone--> 
              
            </div>
            <!--end second col--> 
          </div>
        </div>
        <hr>
        <div class="clearfix rowsep">&nbsp;</div>
        <div class="row">
        <div class="col-lg-100 text-center">
          <button class="btn smallbtn greenbtn btn-action" type="submit" onclick="return checkvalid();">Save</button>
          <button class="btn smallbtn redbtn btn-action" type="button" onclick="window.location.href='<?php echo site_url('insurance-company-management');?>'">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>
<!--Add People END/-->
<?php include 'company.php';?>
</div>
<div class="container text-center"> </div>
</div>
