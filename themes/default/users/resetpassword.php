<?php include('vendorJS.php');?>

<div id="add_venderpage" class="heavy_space_small_device">
  <div class="container">
    <div class="table-responsive">
      <div class="small_center_box">
        <?php
  // echo validation_errors('<p class="error">');
// echo '<p class="succeess">' .$this->session->flashdata('success_msg').'</p>';

?>
        <h3 class="thin title">User Management - <?php echo $title; ?></h3>
        <form name="addvendor" id="addvendor" method="post" action="<?php echo site_url('administration/user-management/reset-password/'.$UserDetail[0]['ID']);?>">
          <div class="row">
            <div class="col-md-100">
              <div class="top-margin clearfix">
                <label class="col-md-100 full_label">Email: <span class="text-danger">*</span></label>
                <div class=" col-md-100 text-left"><?php echo $UserDetail[0]['Username'];?></div>
              </div>
              <div class="top-margin clearfix">
                <label class="col-md-100">Password: <span class="text-danger">*</span></label>
                <div class=" col-md-100">
                  <input type="password" name="password" id="password" maxlength = "100" class="form-control" >
                  <?php echo form_error('password','<p class="error">','</p>');?></div>
              </div>
              <div class="top-margin clearfix">
                <label class="col-md-100">Confirm Password: <span class="text-danger">*</span></label>
                <div class=" col-md-100">
                  <input type="password" name="confirm_password" id="confirm_password" maxlength = "100" class="form-control" >
                  <?php echo form_error('confirm_password','<p class="error">','</p>');?></div>
              </div>
            </div>
          </div>
          <hr>
          <div class="row">
            <div class="col-lg-100 text-center top-margin">
              <button class="btn btn-action greenbtn" type="submit" onclick="return checkvalid();">Save</button>
              <button class="btn btn-action redbtn" type="button" onclick="window.location.href='<?php echo base_url();?>administration/user-management'">Cancel</button>
            </div>
            <div class="top-margin">&nbsp;</div>
          </div>
        </form>
      </div>
      
      <!--Search Vendor END/--> 
      
    </div>
    <div class="container text-center"> </div>
  </div>
</div>
