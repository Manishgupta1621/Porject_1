<div class="container">
  <div class="row table-responsive">
    <article class="col-xs-100 maincontent">
      <div class="col-md-100 col-md-offset-0 col-sm-100 col-sm-offset-0">
        <div class="panel panel-default login_box">
          <div class="panel-body">
            <h3 class="thin text-center title">Resend Confirmation Code</h3>
            <?php
                     echo validation_errors('<p class="error text-center">');
                     echo '<p class="error text-center">' .$this->session->flashdata('message').'</p>';
                ?>
            <div><?php echo '<p class="succeess text-center">' .$this->session->flashdata('message_success').'</p>'; ?></div>
            <form action="<?php echo site_url('resend-code');?>" method="post">
              <div class="top-margin clearfix">
              <div class="slider_content_row_2">
                <label class="col-md-100">Email <span class="text-danger">*</span></label>
                <div class=" col-md-100">
                <div class="slider_txtfield">
                  <input type="text" class="form-control" name="email">
                  </div>
                </div>
              </div>
              </div>
              <div class="top-margin clearfix">
                <div class="col-md-40 col-md-offset-60 text-right">
                  <button class="btn btn-action" type="submit">Continue</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </article>
  </div>
</div>
