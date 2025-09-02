<div class="container">
  <ol class="breadcrumb">
    <li><a href="<?php echo base_url() ?>">Home</a></li>
  </ol>
  <div class="row">
    <article class="col-xs-100 maincontent">
     <!-- <header class="page-header">
        <h1 class="page-title">Sign in</h1>
      </header>-->
      <div class="col-md-100 col-md-offset-0 col-sm-100 col-sm-offset-0">
        <div class="panel panel-default login_box">
          <div class="panel-body">
            <h3 class="thin text-center title">Please enter in your beta code.</h3>
            <p class="text-muted"><?php echo $message = getQuoteMessage();?></p>
          
            <?php echo validation_errors('<p class="error">'); ?>
            <?php  echo '<p class="error">' .$this->session->flashdata('message').'</p>';?>
            <div><?php echo '<p class="succeess">' .$this->session->flashdata('message_success').'</p>'; ?></div>
            <form action="<?php echo site_url('signup/beta');?>" method="post">
              <div class="top-margin clearfix">
                <label class="col-md-100">Code <span class="text-danger">*</span></label>
                <div class=" col-md-100">
                  <input type="text" class="form-control login_user" name="beta_code">
                </div>
              </div>
              
            
              <div class="top-margin clearfix">
                
                <div class="col-md-59 text-right">
                  <button class="btn btn-action" type="submit">Submit</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </article>
  </div>
</div>