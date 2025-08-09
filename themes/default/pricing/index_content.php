<div class="container pricingContainer">

<p>&nbsp;</p>

<div class="accountLevelRow" id="pricing">
	<div class="container_plan_table pricing-slogan">
	    <h4><b>Our slogan is <span>"Simple Tools for Working Fools"</span><BR>and we
continue that philosophy with a SIMPLE fee structure</b></h4>
		<h3>ACCOUNT LEVELS</h3>
		<div class="plan-box plan-5">
            <h2>PRO ACCESS</h2>
            <div class="pricing">
              
                <div class="annually">
                    <p><span class="price">$0.00</span>/ per month</p>
                </div>
            </div>
            <ul class="features">
                <li>Receive Keys*</li>
                <li>Free JobCapper Profile</li>
                <li>Free Business Card</li>
                <li>Free Pro Account Trial (100 records**)</li>
				<li>Limited Business Card Searches***</li>
				<li>Limited Saves & Handshakes***</li>
            </ul>
            <div class="plan-button">
                <a href="<?php echo site_url('signup');?>" class="btn-plan">SIGN UP NOW</a>
            </div>
           
        </div>
		<div class="plan-box plan-5">
            <h2>PRO PLUS</h2>
            <div class="pricing">
              
                <div class="annually">
                    <p><span class="price">$25.00</span>/ per month</p>
                </div>
            </div>
            <ul class="features">
                <li>Includes Pro Access Features +</li>
                <li>1 Location and 1 Master Key Included</li>
                <li>Additional Locations - $0 per month</li>
                <li>Additional Keys - $25 per month*</li>
				<li>Print and Export Job & Financial Reports</li>
				<li>Print Checks</li>
				<li>Upload Job Documents & Photos</li>
				<li>Unlimited Jobs</li>
				<li>Unlimited Vendors</li>
				<li>Unlimited Clients</li>
				<li>Unlimited Financial Accounts</li>
				<li>Unlimited Reports</li>
				<li>Unlimited Business Card Searches</li>
				<li>Unlimited Saved Business Cards</li>
				<li>Unlimited Handshakes</li>
            </ul>
            <div class="plan-button">
                <a href="<?php echo site_url('signup');?>" class="btn-plan">SIGN UP NOW</a>
            </div>
           
        </div>
		
	</div>
</div>	

<div class="rowGroupPricing">
<div class="pricing_table_page">
	<p ALIGN=CENTER STYLE="margin-bottom: 0.11in"><FONT SIZE=4><B>Here at
JobCapper, we believe in providing a quality product at a fair
price</B></FONT></p>
			
			<ul class="priceing_list sam_say_box">
				<li><span>We never "bundle" or charge for services you don’t want
				or need!</span><span class="mobile-seperate"> JobCapper’s simple fee structure lets
					you tailor a subscription to fit your needs.</span>
				</li>
				<li><span>We won't "trick" you with non-refundable fees for services that you
				didn’t use!</span><span class="mobile-seperate"> JobCapper bills on the first of each
					month, for services provided during the previous month.</span></li>
				<li><span>We don't require you to enter a long-term contract, with cancellation
				fees!</span><span class="mobile-seperate"> JobCapper’s billing is month-to-month with
					no cancellation fees.</span></li>
				<li><span>We won't punish you if you forget to cancel services before the bill date
			    !</span><br> We know you are busy and may not remember
				to cancel services until our bill reminds you.  That’s why
				JobCapper only bills for keys and locations that remain active
				after the 5<SUP>th</SUP> of each month, effectively giving you a
				5-day grace period to cancel unused services.<I>  *All keys
				and locations that are active at any time between the 6</I><SUP><I>th</I></SUP><I>
				and the last day of the month, will be billed on the 1</I><SUP><I>st</I></SUP><I>
				of the following month, with no prorating.</I></li>
				<li><span>We never
				take you or your money for granted!</span><span class="mobile-seperate"> JobCapper
				appreciates every customer and we realize that we cannot survive
					without <U><a href="<?php echo site_url('signup');?>">YOU</a></U>!</span></li>
				<li><span>We believe that if we deliver a quality product, our customers will never complain about the price!</span></span></li>
			</ul>
</div>
</div>

<p class="middle_para"> Simply put: JobCapper bills on the 1<sup>st</sup>
of each month, for services you actually want and use between the 6<sup>th</sup>
and the end of the previous month, with no prorating, no cancellation
fees, and no tricks!</p>






<p STYLE="margin-bottom: -0.20in"><BR><BR>
</p>
<p STYLE="margin-bottom: 0.11in"><FONT SIZE=2 STYLE="font-size: 9pt"><I>*Keys
are explained on the </I></FONT><FONT COLOR="#0070c0"><FONT SIZE=2 STYLE="font-size: 9pt"><I><U><a href="<?php echo site_url('home/featurelist');?>">features</a></U></I></FONT></FONT><FONT SIZE=2 STYLE="font-size: 9pt"><I>
page.  Keys may only be issued to registered and verified users of
JobCapper.  The minimum user level for JobCapper is the Pro Access
account, which is available to anyone at no cost.  Key fees are
billed to the Pro Plus Account that issues the key.  Keys to multiple
locations may be issued to a single user and each key is billed per
location.</I></FONT></p>
<p STYLE="margin-bottom: 0.11in"><FONT SIZE=2 STYLE="font-size: 9pt"><I>**Pro
Access accounts have full access to all job management and accounting
features, up to 100 records.  After 100 records, account must be
updated to a Pro Account or be restricted from entering more records until upgrading to pro plus. 
All other Pro Access features will continue at no charge.</I></FONT></p>
<p STYLE="margin-bottom: 0.11in"><FONT SIZE=2 STYLE="font-size: 9pt"><I>***Business
Card searches are when a user searches the JobCapper database to find
service providers’ cards.  JobCapper may limit number of searches
per month, for Pro Access users.  JobCapper may also limit the total
number of saved business cards or the number of saves per month, as
well as the number of Handshakes that may be sent by Pro Access
users. These limits may be updated or changed by JobCapper, at any
time, with or without notice.  </I></FONT>
</p>


</div>
<p>&nbsp;</p>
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
