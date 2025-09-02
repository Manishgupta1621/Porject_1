<script type = "text/javascript" >
    history.pushState(null, null, 'confirmation');
   window.addEventListener('popstate', function(event) {
    history.pushState(null, null, 'confirmation');
    });
    </script>

<div class="container signupContainer">
  <div class="row table-responsive">
    <article class="col-xs-100 maincontent">
      <div class="col-md-100 col-md-offset-0 col-sm-100 col-sm-offset-0 signup_area">
        <div class="panel panel-default">
          <div class="panel-body" style="min-height:px;">
            <ul class="top_steps">
              <li class="done"><a href="#"><span class="number">1</span>
                <div class="step_name"><span>Step one</span>Signup</div>
                </a></li>
              <li class="active"><a href="#"> <span class="number">2</span>
                <div class="step_name"><span>Step two</span>Verify</div>
                </a></li>
              <li><a href="#"> <span class="number">3</span>
                <div class="step_name"><span>Step three</span>complete profile</div>
                </a></li>
              <?php /*<li><a href="#"><span class="number">4</span>
                <div class="step_name"><span>Step Four</span>Plans & Payment</div>
                </a></li>
             
              <li><a href="#"><span class="number">5</span>
                <div class="step_name"><span>Step five</span>Confirmation</div>
                </a></li>*/?>
              <li><a href="#"><span class="number">4</span>
                <div class="step_name"><span>Step Four</span>Confirmation</div>
                </a></li>
            </ul>
            <h3 class="thin text-center main_title">Code Confirmation</h3>
            <?php
                     echo validation_errors('<p class="error text-center">');
                     echo '<p class="error text-center">' .$this->session->flashdata('message').'</p>';
                ?>
            <div><?php echo '<p class="succeess text-center">' .$this->session->flashdata('message_success').'</p>'; ?></div>
            <form action="<?php echo site_url('confirmation');?>" method="post" enctype="multipart/form-data" class="half_label confirm_code_box">
              <div class="error"> <?php echo $this->session->flashdata('error_confirmation_code');?></div>
              <?php if($this->session->flashdata('message_success'))  {?>
              <div class="succeess"> </div>
              <?php } ?>
              <p class="regular">Your information was received.  JobCapper needs to authenticate your email address.  You should receive an email containing a confirmation code within a few minutes.  Click the link contained in the email or enter the confirmation code below.</p>
              <div class="top-margin clearfix">
                <div class="slider_content_row_2">
                  <label class="col-md-100 text-left">Enter Confirmation Code: <span class="text-danger">*</span></label>
                  <div class=" col-md-100">
                    <div class="slider_txtfield">
                      <input type="text" name="confirmation_code" id="confirmation_code" maxlength = "100" class="form-control" value="<?php echo $this->input->post('confirmation_code');  ?>">
                    </div>
                    <?php echo form_error('confirmation_code','<p class="error">','</p>');?></div>
                </div>
              </div>
  
              <div class="top-margin clearfix">
                <div class="col-md-100">
                  <a href="<?php echo site_url('resend-code');?>">Resend Confirmation Code</a>
                </div>
              </div>
                  
              <div class="top-margin clearfix">
                <div class="col-md-100 text-center">
                  <button class="btn btn-action arrow_btn_green" type="submit">Next</button>
                </div>
              </div>
              <div class="top-margin clearfix">
                <div class="col-md-100 "> </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </article>
    <!-- /Article --> 
  </div>
</div>
<!-- /container --> 
