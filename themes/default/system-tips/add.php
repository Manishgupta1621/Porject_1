<div id="add_venderpage" class="heavy_space_small_device">
<div class="container">
  <div class="table-responsive">
    <div class="small_center_box">
      <h3 class="title">Add System Tip</h3>
      <p class="error"></p>
      <form name="addvendor" id="addvendor" method="post" action="<?php echo site_url('systemtip/add');?>">
        <div class="row">
          <div class="col-md-100">
            <div class="top-margin clearfix">
            <div class="slider_content_row_2">
              <label class="col-md-100">Message: <span class="text-danger">*</span></label>
              <div class=" col-md-100">
                <div class="slider_txtfield"><textarea class="form-control" name="message" style="min-height:150px;"><?php echo @$_POST['message'] ?></textarea></div>
                <?php echo form_error('message','<p class="error text-left">','</p>');?> </div>
            </div>
          </div></div>
        </div>
        <hr>
        <div class="row">
          <div class="col-lg-100 text-center">
            <button class="btn btn-action greenbtn" type="submit" onclick="return checkvalid();">Save</button>
            <button class="btn btn-action redbtn" type="button" onclick="window.location.href='<?php echo site_url('systemtip');?>'">Cancel</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div></div>
