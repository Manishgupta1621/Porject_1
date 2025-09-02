<div id="add_venderpage" class="heavy_space_small_device">
  <div class="container">
    <div class="table-responsive">
      <div class="small_center_box">
        <h3 class="title">Edit - System Tip</h3>
        <?php
			 echo validation_errors('<p class="error">');
			 echo '<p class="succeess">' .$this->session->flashdata('success_msg').'</p>';
 				?>
        <form name="form1" method="post" action="<?php echo site_url('systemtip/edit/'.$SystemTipDetail[0]['ID']);?>">
          <div class="row">
            <div class="col-md-100">
              <div class="top-margin clearfix"><div class="slider_content_row_2">
                <label class="col-md-100">Message: <span class="text-danger">*</span></label>
                <div class=" col-md-100">
                  <div class="slider_txtfield"><textarea class="form-control" name="message" style="min-height:150px;"><?php echo $SystemTipDetail[0]['Message'] ?></textarea></div>
                  <?php echo form_error('message','<p class="error text-left">','</p>');?> </div>
              </div></div>
              <div class="col-md-100"></div>
            </div>
          </div>
          <hr>
          <div class="row">
            <div class="col-lg-100 text-center">
              <button class="btn btn-action greenbtn" type="submit"  onclick="return checkvalid();">Save</button>
              <button class="btn btn-action redbtn" type="button" onclick="window.location.href='<?php echo site_url('systemtip');?>'">Cancel</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
