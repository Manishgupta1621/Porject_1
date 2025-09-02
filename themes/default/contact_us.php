<div class="full_row contact_us_page">
	<div class="container">
		<div class="contactUsWrapper">
			<div class="col-md-50 col-sm-50 col-xs-100 rowCstm_p1">
				<div class="contactBlockOne">
					<h1 class="contactHeading">Our Location</h1>
					<div class="mapLocation">
						<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3368.701101136318!2d-98.82015458482749!3d32.400373181087325!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x86511548e3f0212d%3A0x65774f4fbd98d755!2s214+S+Seaman+St%2C+Eastland%2C+TX+76448%2C+USA!5e0!3m2!1sen!2sin!4v1492518428391" width="600" height="350" frameborder="0" style="border:0" allowfullscreen></iframe>
					</div>
					
				</div>
			</div>
			
			
			<div class="col-md-50 col-sm-50 col-xs-100 rowCstm_p1">
				<div class="contactBlockTwo">
					<!--<img src="<?php echo SITE_THEME;?>default/assets/css/images/contact_baner_0.jpg"/>-->
					<div class="contactUsHolder">
						<h1 class="contactHeading">Connect to Us</h1>
						<ul class="addressDetails">
							<li><i class="fa fa-map-marker" aria-hidden="true"></i><span>214 S Seaman St<br> Eastland, TX 76448</span></li>
							<li><i class="fa fa-mobile" aria-hidden="true"></i><span>(254)-629-2550</span></li>
							<li><i class="fa fa-envelope" aria-hidden="true"></i><a href="mailto:Info@JobCapper.com">Info@JobCapper.com</a></li>
							<li><i class="fa fa-globe" aria-hidden="true"></i><a href="https://jobcapper.com/">JobCapper.com</a></li>
							<li><i class="fa fa-facebook-square" aria-hidden="true"></i><a class="facebook-text" href="https://www.facebook.com/JobCapper"> facebook.com/JobCapper</a></li>
						</ul>
					</div>
					<div class="" style="display:none;">
						<div class="accountingLine"><h3>Actual <span>Accounting</span> Software For <span>Contractors</span></h3></div>
						<h3 class="tradeManTitle">"The Tradesmen's Trade Secret"</h3>
					</div>
					
				</div>
			</div>
			<!--<div class="jobFacebookLink">
				<div class="jobFacebookLink_container">
				<label>Find Us On <i class="fa fa-facebook-square" aria-hidden="true"></i>:<a href="https://www.facebook.com/JobCapper"> facebook.com/JobCapper</a></label>
				<img src="<?php echo SITE_THEME;?>default/assets/css/images/gurantee_logo.png"/>
				</div>
			</div>-->
		</div>
	</div>
</div>

<center><p class="subfootermenu">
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