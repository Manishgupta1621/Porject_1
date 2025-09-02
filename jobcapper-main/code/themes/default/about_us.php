<div class="full_row about_us_pge">
<div class="container inContainer">
  <div class="custmWrrpr">
	  <div class="new_aboutUs">
		<div class="col-md-50 col-sm-50 col-xs-100 blocks_one">
			<h1 class="heading_right_title">
				<span>About Us</span>
			</h1>
				<div class="lft_content_block">
				<img src="<?php echo SITE_THEME;?>default/assets/css/images/ceo_1.jpg"/>
				<div class="ceoDetails">
					<h3>Sam Williams</h3>
					<label>CEO & Founder</label>
					<span>Building Contractor, Family Man, Firefighter, Software Enthusiast, & Amateur Archaeologist</span>
				</div>
			</div>
			<div class="right_text_about">
				<h3>Money Is In The <span>Details</span></h3>
				<p>Contractors have many tools, yet JobCapper 
				is the one itegral tool contractors have
				been missing that will bring them into the
				21st century. Whether in the field or in the
				office, JobCapper simply does what it needs
				to do without all the fuss. From simple ac-
				counting tools to networking, let us take
				care of the rest so you can do what you do
				best!</p>
               
				<h3>Simple <span>Accounting</span> Tools</h3>
				<p>Reduce clutter from mounds of paperwork
				and get a handle on your finances.
                Single-Sheet, Job-Specific Accounting, coupled
                with sales tracking & cloud based mobile access 
                make JobCapper the practical solution for every contractor! </p>
				
				<ul>
				<p> </p>
				<li><span>Upload Documents, Track Job Progress, & Manage
				Your Business From Anywhere.</span></li>
				</ul>
			</div>
		
			<div class="bottom_content_first">
				<img src="<?php echo SITE_THEME;?>default/assets/css/images/shadow_job.png"/>
				<div class="bottomContent">
					<h3><strong>Plug</strong> Holes Before They Get Too Big</h3>
					<p>We've all been there... trying to do it all. Not having
					an organized way to keep track of things that go
					along with your natural work-flow process in real
					time forces you to catch up after the fact. Profitability 
					is not something you should just hope for.
					Contractors need and deserve a daily snapshot of
					where we are at.</p>
				</div>
			</div>
		</div>
		<div class="col-md-50 col-sm-50 col-xs-100 blocks_two">
			<h1 class="heading_left_title">
				<span>Why JobCapper?</span>
			</h1>
			<div class="right_text_about secondRightBlock-1">
				<h3>Created by <span>Contractors </span>for <span>Contractors</span></h3>
				<p>While there are many accounting programs out there, none of them are specific to
our industry. We have heard your needs, and we have created a solution so you can
get on top of things. Whether you are a single person operation or you have a hundred
salespeople, you need JobCapper.</p>
				
			</div>
			<div class="lft_content_block secondRightBlock-2">
				<img src="<?php echo SITE_THEME;?>default/assets/css/images/your_sales.jpg"/>
				<ul class="pointForSales right_text_about">
					<li>
						<h3><span>Easy</span> To Use</h3>
						<span>It's not about bells and
whistles here at JobCapper.  
It's about giving you
something that helps
you get back to your real
business.</span>
					</li>
					<li class="second_border_both">
						<h3><span>Pro</span> Support</h3>
						<span>Our contractors are first.
Techies second, but we
can solve any JobCapper
issue or question you may
have.</span>
					</li>
					<li>
						<h3>Get<span> Rewarded</span></h3>
						<span>If you love JobCapper,
why not tell your friends
and co-workers and get
rewarded for it.</span>
					</li>
				</ul>
				
			</div>
			<div class="bottom_content_first">
				
				<div class="bottomContent bottom_right_content-1">
					<h3><strong>Networking:</strong> From Team Assembly to Vendors</h3>
					<p>Need to find good salespeople? How about locating sub-contractors or vendors? 
					JobCapper has the tools for working fools. Every user gets a free searchable 
profile and digital business card so you can search and be found. Connect
to others in the industry with the click of a the button.</p>
				</div>
			</div>
		</div>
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
</div>
