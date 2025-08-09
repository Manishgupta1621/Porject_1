<title>Tools For Contractors - Best Software For Home Repair  Businesses</title>
<meta name="description" content="Your job management and construction software home. Login to manage your specialty trade now.">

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
            <h3 class="thin text-center title">Sign in to your account</h3>
            <p class="text-muted"><?php echo $message = getQuoteMessage();?></p>
            <?php echo validation_errors('<p class="error">'); ?>
            <?php  echo '<p class="error">' .$this->session->flashdata('message').'</p>';?>
            <div><?php echo '<p class="succeess">' .$this->session->flashdata('message_success').'</p>'; ?></div>
            <form action="<?php echo site_url('login');?>" method="post">
              <div class="top-margin clearfix">
                <div class="slider_content_row_2">
                  <label class="col-md-100">Email <span class="text-danger">*</span></label>
                  <div class=" col-md-100">
                    <div class="slider_txtfield">
                      <input type="text" class="form-control login_user" name="username">
                    </div>
                  </div>
                </div>
              </div>
              <div class="top-margin clearfix">
                <div class="slider_content_row_2">
                  <label class="col-md-100">Password <span class="text-danger">*</span></label>
                  <div class="col-md-100">
                    <div class="slider_txtfield">
                      <input type="password" class="form-control login_pass"  name="password">
                    </div>
                  </div>
                </div>
              </div>
              <div class="top-margin clearfix">
                <div class="slider_content_row_2">
                  <div class="col-sm-60"> <b><a href="<?php echo site_url('lost-password');?>">Forgot password</a> | <a href="<?php echo site_url('signup');?>">Signup</a></b> </div>
                  <div class="col-sm-40 text-right loginBtnHolder" style="">
                    <button class="single_btn greenbtn" type="submit">Sign in</button>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </article>
  </div>
  <div class="footerLinks"><center><p class="subfootermenu">
                        <a href="<?php echo site_url('home') ?>">Home</a>
						<a href="<?php echo site_url('home/featurelist') ?>">Features</a>
						
							<?php if($this->session->userdata('user_id')!=''){ ?>
								<?php }else { ?>
								<a href="<?php echo site_url('pricing');?>">Pricing</a>
							<?php } ?>
						
						<a href="<?php echo site_url('home/about') ?>">About Us</a>
						<a href="<?php echo site_url('forum/viewforum.php?f=2') ?>">FAQ</a>      
						<!--<a href="<?php echo site_url('home/free_account') ?>">Free Account</a>-->
						<a  href="<?php echo site_url('contact-us');?>">Contact Us </a>
						<a  href="<?php echo site_url('signup');?>">Signup </a>
						<a  href="<?php echo site_url('login');?>"> <font size="4"><b>Login</b></font> </a>
</p></center> 
  </div>
</div>
<script src="<?php echo SITE_THEME;?>default/assets/js/login.js" type="text/javascript"></script>

