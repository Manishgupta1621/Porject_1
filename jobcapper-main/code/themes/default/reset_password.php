<div class="container">
  <div class="row table-responsive">
    <article class="col-xs-100 maincontent">
    
      <div class="col-md-100 col-md-offset-0 col-sm-100 col-sm-offset-0">
        <div class="panel panel-default login_box">
          <div class="panel-body">
           <h3 class="thin text-center title">Reset Password</h3>
            <?php
 echo validation_errors('<p class="error">');
 echo '<p class="error">' .$this->session->flashdata('message').'</p>';
  ?>
            <div><?php echo '<p class="succeess">' .$this->session->flashdata('message_success').'</p>'; ?></div>
            <form action="" method="post">
				<div class="top-margin clearfix"><div class="slider_content_row_2">
                <label class="col-md-100">Account ID <span class="text-danger"></span></label>
                <div class="col-md-100">
                 <div class="slider_txtfield"> <input type="text" class="form-control" name="account_id"  value='<?php if($userid !=''){ echo $userid; }  ?>' readonly></div>
                </div>
              </div>
              </div>
              
              <div class="top-margin clearfix"><div class="slider_content_row_2">
                <label class="col-md-100">User Email <span class="text-danger"></span></label>
                <div class="col-md-100">
                  <div class="slider_txtfield"><input type="text" class="form-control" name="user_email" value='<?php if($useremail !='') { echo $useremail; } ?>' readonly></div>
                </div>
              </div></div>
              <div class="top-margin clearfix"><div class="slider_content_row_2">
                <label class="col-md-100">Password <span class="text-danger">*</span></label>
                <div class="col-md-100">
                 <div class="slider_txtfield"> <input type="password" class="form-control" name="reset_password"></div>
                </div>
              </div></div>
              <div class="top-margin clearfix"><div class="slider_content_row_2">
                <label class="col-md-100">Confirm Password <span class="text-danger">*</span></label>
                <div class="col-md-100">
                  <div class="slider_txtfield"><input type="password" class="form-control" name="reset_password_new"></div>
                </div>
              </div></div>
             
          <div class="top-margin clearfix">
          <div class="col-md-40 col-md-offset-60 text-right">
                  <button class="btn btn-action" type="submit">Continue</button></div></div>
               
            </form>
          </div>
        </div>
      </div>
    </article>
    
    <!-- /Article --> 
    
  </div>
</div>
<!-- /container --> 

