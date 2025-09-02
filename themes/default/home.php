<link href='//fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800' rel='stylesheet' type='text/css'>
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/css/style-landing-page.css">


<script type="text/javascript">
$(function() {
	
$('#videoplayer').on('touchstart', function (e) {

    if (this.paused) {
        this.play();
		
		$('.videoOverlay').hide();

    }
    else {
        this.pause();
		
		$('.videoOverlay').show();
    }
    e.preventDefault();
});
	
$('#videoplayer').on('click', function (e) {
    if (this.paused) {
        this.play();
		$('.videoOverlay').css('display','none');

    }
    else {
        this.pause();
		$('.videoOverlay').css('display','block');
    }
    e.preventDefault();
});

});
</script>



 <!--<div class="home_slider">
 <ul class="bxslider">
    <li><img src="<?php //echo SITE_THEME;?>default/assets/images/home_slide1.jpg" align="" /></li>
    <li><img src="<?php //echo SITE_THEME;?>default/assets/images/home_slide2.jpg" align="" /></li>
    <li><img src="<?php //echo SITE_THEME;?>default/assets/images/home_slide3.jpg" align="" /></li>
  </ul>
  <div class="bottom_triangles"></div>
  <div class="clear"></div>
</div>-->
<div class="full_row">
  <div class="home_container">
    <h1 class="home_title">Revolutionizing <span>Job Management</span><i>JobCapper Is The Most Important Tool A Contractor Can Have.</i></h1>
    <div class="home_teasers full_row">
      <div class="home_teaser_block "> <img src="<?php echo SITE_THEME;?>default/assets/images/jobcapreportcrop.jpg" alt="" />
        <div class="home_teaser_block_overlay">
          <h3>Single-Sheet Job View</h3>
          <p>Easily Add, Edit, & Track all material, labor and
            commission expenses in 1 simple, printable report
			</p>
        </div>
      </div>
      <div class="home_teaser_block"> 
	  
	  <video controls width="400" height="250" id="videoplayer" poster="<?php echo SITE_THEME;?>default/assets/images/poster.png" >
		<source src="<?php echo SITE_THEME;?>default/assets/videos/JobCapper_Overviewmp4.mp4" type="video/mp4">
		<source src="<?php echo SITE_THEME;?>default/assets/videos/JobCapper_Overviewoog.ogg" type="video/ogg">
		<source src="<?php echo SITE_THEME;?>default/assets/videos/JobCapper_Overviewmp4.webm" type="video/webm">
	  </video>
	  <!--<div class="home_teaser_block_overlay">
          //<h3>Unique Networking Features</h3>
          //<p>Extraordinary access to subcontractors, salespeople, tradesmen and suppliers</p>
        //</div>-->
	  <!--<iframe width="400" height="250" src="https://www.youtube.com/embed/88p-pSJkSTg" frameborder="0" allowfullscreen></iframe>-->
	  
	 <!--<img src="<?php// echo SITE_THEME;?>default/assets/images/home_teaser3.jpg" alt="" />-->
        <div class="videoOverlay">
          <h3>Check out Our JobCapper Features Video</h3>
          <p>Extraordinary access to subcontractors, salespeople, tradesmen and suppliers</p>
        </div>
		
		
      </div>
      <div class="home_teaser_block"> <img src="<?php echo SITE_THEME;?>default/assets/images/phone_piccrop.jpg" alt="" />
        <div class="home_teaser_block_overlay">
          <h3>Manage Work From Anywhere</h3>
          <p>JobCapper is mobile-centric, enabling  you to access your information from anywhere</p>
        </div>
      </div>
    </div>
    <p class="regular">Jobcapper's innovative and forward-looking features connect your office, sales force, and production team in ways never before possible!<br />
      PLUS, our real-time job view, cost-analysis and commissions tracking will save you time and $$$</p>
  </div>
</div>
<div class="full_row home_tour_area">
  <div class="home_container">
    <div class="home_tour_details">
      <p>Sign up today and discover how JobCapper can help tranform your business into the profit power-house you always knew it could be.</p>
    </div>
  </div>
</div>
<div class="full_row">
  <div class="home_container">
    <h1 class="home_title">Manage and grow your business with <span><img src="<?php echo SITE_THEME;?>default/assets/images/small_logo.jpg" alt="" /></span></h1>
    <div class="home_reporting">
      <div class="home_reporting_img"><img src="<?php echo SITE_THEME;?>default/assets/images/home_dep.jpg" alt="" /></div>
      <div class="home_reporting_txt">
        <h3>Streamlined Reporting</h3>
        <p style="text-align:justify">Jobcapper's innovative reports offer unprecedented access to individual jobs, material & labor cost totals and percent of profit.  Automated sales commission      tools and real-time profit tracking put you in the driver's seat of your company's finances.</p>
      </div>
    </div>
  </div>
</div>
<div class="full_row home_letter_chat">
  <div class="home_container">
    <div class="home_chat_txt">Have a question or need a custom quote?<span>Give us a call at: (254)629-2550</span></div>
    <!--Chat Now button with text after phone number: "or click the button below to chat."-->
    <div class="home_chat_btn"><a href="<?php echo site_url('signup');?>"">sign up</a></div>
  </div>
</div>
