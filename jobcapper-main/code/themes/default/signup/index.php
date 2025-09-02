<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskedinput.min.js" type="text/javascript"></script>

<!-- Added new for google recaptcha (05-03-2024) - Start -->
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<!-- Added new for google recaptcha (05-03-2024) - End -->

<script type="text/javascript">
$(function(){	
	$("#phone_number").mask("(999)-999-9999");
});
</script>

<div class="container signupContainer">
  <div class="row table-responsive">
    <article class="col-xs-100 maincontent">
      <div class="col-md-100 col-md-offset-0 col-sm-100 col-sm-offset-0 signup_area">
        <div class="panel panel-default">
          <div class="panel-body">
            <ul class="top_steps">
              <li class="active"><a href="#"><span class="number">1</span>
                <div class="step_name"><span>Step one</span>Account Info</div>
                </a></li>
              <li><a href="#"> <span class="number">2</span>
                <div class="step_name"><span>Step two</span>Verify Email</div>
                </a></li>
              <li><a href="#"> <span class="number">3</span>
                <div class="step_name"><span>Step three</span>Set Password</div>
                </a></li>
              <?php /*<li><a href="#"><span class="number">4</span>
                <div class="step_name"><span>Step five</span>Plans & Payment</div>
                </a></li>*/?>
              <li><a href="#"><span class="number">4</span>
                <div class="step_name"><span>Step Four</span>Confirmation </div>
                </a></li>
            </ul>
            <h3 class="thin text-center main_title">SIGN UP FOR A JOBCAPPER ACCOUNT TODAY</h3>
            <!--<p class="text-center text-muted"><? /* php echo $message = getQuoteMessage(); */?></p>-->
            <hr>
            <div><?php echo '<p class="succeess">' .$this->session->flashdata('message_success').'</p>'; ?></div>
            <form action="<?php echo site_url('signup');?>" method="post" class="half_label" id="signup" data-parsley-validate>
              <div class="col-md-48 col-sm-48 col-xs-100">
                <div class="top-margin clearfix">
                <div class="slider_content_row_2">
                  <label class="col-md-35">First Name: <span class="text-danger">*</span></label>
                  <div class=" col-md-100">
                   <div class="slider_txtfield"> <input type="text" name="first_name" id="first_name" maxlength = "100" class="form-control" value="<?php echo $this->input->post('first_name');  ?>" data-parsley-required data-parsley-error-message="The First Name field is required"></div>
                    <?php echo form_error('first_name','<p class="error">','</p>');?></div>
                </div>
                </div>
                <div class="top-margin clearfix"> <div class="slider_content_row_2">
                  <label class="col-md-35">Last Name: <span class="text-danger">*</span></label>
                  <div class=" col-md-100">
                    <div class="slider_txtfield"><input type="text" name="last_name" id="last_name" maxlength = "100" class="form-control" value="<?php echo $this->input->post('last_name'); ?>" data-parsley-required data-parsley-error-message="The Last Name field is required"></div>
                    <?php echo form_error('last_name','<p class="error">','</p>');?></div>
                </div></div>
                <?php /*<div class="top-margin clearfix">
                  <label class="col-md-35">Username: <span class="text-danger">*</span></label>
                  <div class=" col-md-65">
                    <input type="text" name="username" id="username" maxlength = "100" class="form-control" value="<?php echo $this->input->post('username'); ?>">
                    <?php echo form_error('username','<p class="error">','</p>');?></div>
                </div>*/?>
                <div class="top-margin clearfix"> <div class="slider_content_row_2">
                  <label class="col-md-35">Email: <span class="text-danger">*</span></label>
                  <div class=" col-md-100">
                    <div class="slider_txtfield"><input type="text" name="useremail" id="useremail" maxlength = "100" class="form-control" value="<?php echo $this->input->post('useremail'); ?>" data-parsley-required  data-parsley-type="email" data-parsley-error-message="The Email field is required and enter valid email address"></div>
                    <?php echo form_error('useremail','<p class="error">','</p>');?></div>
                </div></div>
                <div class="top-margin clearfix"> <div class="slider_content_row_2">
                  <label class="col-md-35">Confirm Email: <span class="text-danger">*</span></label>
                  <div class=" col-md-100">
                   <div class="slider_txtfield"> <input type="text" name="conform-email" id="conform-email" maxlength = "100" class="form-control" value="<?php echo $this->input->post('conform-email') ?>" data-parsley-required data-parsley-error-message="The Confirm Email field is required and should match with email " data-parsley-equalto="#useremail"></div>
                    <?php echo form_error('conform-email','<p class="error">','</p>');?></div>
                </div></div>
                <div class="top-margin clearfix"> <div class="slider_content_row_2">
                  <label class="col-md-35">Phone Number: <span class="text-danger">*</span></label>
                  <div class=" col-md-100">
                   <div class="slider_txtfield"> <input type="text" name="phone_number" id="phone_number" maxlength = "100" class="form-control" value="<?php echo $this->input->post('phone_number') ?>" data-parsley-required data-parsley-error-message="The Phone field is required"></div>
                    <?php echo form_error('phone_number','<p class="error">','</p>');?></div>
                </div></div>
                <hr>
              </div>
              <div class=" col-md-48 col-md-offset-4 col-sm-48 col-xs-100">
                <div class="termsforsignip">
                  <div class="terms_details">
                    <h6>1. ACKNOWLEDGEMENT AND ACCEPTANCE OF TERMS OF USE.</h6>
                    <p style="text-align:justify">JobCapper.com/JobCapper LLC (the "Company"), maintains this website (the 
                      
                      "Site") as a service to its customers. Use of the Site or any current or future 
                      
                      service(s) provided to you by JobCapper (collectively the "Services"), constitutes 
                      
                      agreement to comply with and be bound by these terms and conditions and any 
                      
                      operating rules, regulations, policies, and procedures that may be modified from 
                      
                      time-to-time on the Site (collectively, the "Terms"). These terms govern your 
                      
                      access to and use of JobCapper.com, the services, and any information, 
                      
                      products, software, and/or features made available to you. If you are using the 
                      
                      Site or Services on behalf of your employer, you represent that you are 
                      
                      authorized to accept these Terms on your employer's behalf. In the case of any 
                      
                      violation of the Terms, JobCapper.com reserves the right to seek all remedies 
                      
                      available by contract, law and in equity for such violations. The Terms apply each 
                      
                      and every time you visit JobCapper.com and/or use the services made available 
                      
                      through the Site.  ANY VIOLATION OF THESE TERMS MAY RESULT IN THE 
                      
                      IMMEDIATE SUSPENSION OR TERMINATION OF YOUR ACCOUNT, AND/OR 
                      
                      SUCH OTHER ACTION PERMITTED IN ACCORDANCE WITH THESE TERMS 
                      
                      OR APPLICABLE LAW.</p>
                    <h6>2. ABUSE OF SERVICES.</h6>
                    <p style="text-align:justify">Except as permitted and facilitated through the JobCapper user interface, you 
                      
                      agree that you will not use the JobCapper website in any manner or for any form 
                      
                      of Internet abuse, including but not limited to: (a) distributing, publishing, or 
                      
                      sending any kind of unsolicited or unwelcome email to any JobCapper 
                      
                      subscriber, member, user or advertiser (commonly referred to as "junk mail" or 
                      
                      "spam"), including, without limitation, mass promotions, unauthorized or 
                      
                      unsolicited commercial advertising, informational announcements and 
                      
                      solicitations, anywhere on the Internet; (b) posting a single article or substantially 
                      
                      similar articles to an excessive number of pages within any newsgroups or 
                      
                      discussion forums provided by JobCapper or any use of your JobCapper account 
                      
                      to make similar postings on any website; (c) repeated or deliberate posting of 
                      
                      articles that are off-topic in any such forums or groups; (d) posting commercial 
                      
                      advertising in any such forums or groups, unless it is specifically permitted to be 
                      
                      posted within that group; or (e) violating the CAN-SPAM Act.
                      
                      You further agree that you will not (a) utilize or manipulate the subscription 
                      
                      services offered by JobCapper, whether paid or complimentary, in any manner 
                      
                      that is not consistent and in accordance with the intended purpose and 
                      
                      functionality of such services; (b) utilize multiple free or paid accounts or register 
                      
                      with multiple email accounts or utilize any other illegitimate method to gain 
                      
                      access or use of services offered through the JobCapper website, which would 
                      
                      otherwise require payment of subscription fees. </p>
                    <h6>3. ENFORCEMENT.</h6>
                    <p style="text-align:justify">Company reserves the right and has absolute discretion to enforce the Terms.
                      
                      Company may, in its sole discretion, immediately terminate or suspend the 
                      
                      Services and/or access to this Site, if it determines that your services, offerings 
                      
                      or activities violate the Terms. Without limitation, Company also reserves the 
                      
                      right to cooperate with appropriate law enforcement agencies to assist in the 
                      
                      investigation and prosecution of any illegal conduct. If you want to report any 
                      
                      violations of these guidelines, please contact supportjc@JobCapper.com.</p>
                    <h6>4. MODIFICATIONS TO THE SITE.</h6>
                    <p style="text-align:justify">Company reserves the right to amend the Terms and modify or discontinue all or 
                      
                      part of the Site, temporarily or permanently, with or without notice, and is not 
                      
                      obligated to support or update the Site. The amended Terms shall automatically 
                      
                      become effective immediately after they are initially posted on this Site. Your 
                      
                      continued use of the Site after the posting of the amended Terms on the Site 
                      
                      constitutes your affirmative: (a) acknowledgment of the Terms and its 
                      
                      modifications; and (b) agreement to abide and be bound by the Terms, as 
                      
                      amended. Should you object to any modifications of the Terms, your only 
                      
                      recourse is to immediately: (a) terminate use of the Site and/or Services; and (b) 
                      
                      notify Company of termination.</p>
                    <h6>5. LINKS TO THIRD PARTY SITES ARE NOT ENDORSEMENTS.</h6>
                    <p style="text-align:justify">The Site may contain links to third-party web sites. The linked sites are not under 
                      
                      the control of Company, and Company is not responsible for the contents or 
                      
                      policies of any linked site. Company provides these links as a convenience only, 
                      
                      and a link does not imply endorsement of, sponsorship of, or affiliation with the 
                      
                      linked site by Company. JobCapper member and/or advertiser websites, linked 
                      
                      within JobCapper, are owned and operated by independent retailers or service 
                      
                      providers, and therefore, Company cannot ensure that you will be satisfied with 
                      
                      their products, services or practices. You should make whatever investigation 
                      
                      you feel necessary or appropriate before proceeding with any transaction with 
                      
                      any of these third parties. </p>
                    <h6>6. INTELLECTUAL PROPERTY RIGHTS.</h6>
                    <p style="text-align:justify">The Site is proprietary to Company. All the text, images, marks, logos and other 
                      
                      content of the Site ("Site Content") is proprietary to Company or to third parties 
                      
                      from whom Company has obtained permission. Company authorizes you to view, 
                      
                      download, and print the Site Content provided that: (a) you may only do so for 
                      
                      your own personal and non-commercial use; (b) you may not copy, publish or 
                      
                      redistribute any Site Content; (c) you may not modify Site Content; (d) you may 
                      
                      not remove any copyright, trademark, or other proprietary notices that have been 
                      
                      placed in the Site Content by Company. Except as expressly permitted above, 
                      
                      reproduction or redistribution of the Site Content, or any portion of the Site 
                      
                      Content, is strictly prohibited without the prior written permission of Company. To 
                      
                      request permission, you may contact Company at supportjc@JobCapper.com. 
                      
                      You represent and warrant that your use of Site Content will be consistent with 
                      
                      this license and will not infringe or violate the rights of any other party or breach 
                      
                      any contract or legal duty to any other parties. </p>
                    <h6>7. WARRANTY.</h6>
                    <p style="text-align:justify">THIS SITE IS PROVIDED ON AN "AS IS", "AS AVAILABLE" BASIS. NEITHER 
                      
                      COMPANY, NOR ITS PARENT CORPORATION, REPRESENTS OR 
                      
                      WARRANTS THAT THE SITE WILL BE AVAILABLE, ACCESSIBLE, 
                      
                      UNINTERRUPTED, TIMELY, SECURE, ACCURATE, COMPLETE, ENTIRELY 
                      
                      ERROR-FREE OR VIRUS FREE NOR DOES COMPANY MAKE ANY 
                      
                      WARRANTY AS TO THE RESULTS THAT MAY BE OBTAINED FROM THE 
                      
                      USE OF THE SITE OR AS TO THE ACCURACY OR RELIABILITY OF ANY 
                      
                      CONTENT OR ANY INFORMATION OR PRODUCTS OBTAINED THROUGH 
                      
                      THE SITE OR THAT DEFECTS IN THE SITE WILL BE CORRECTED. YOU 
                      
                      EXPRESSLY ACKNOWLEDGE THAT THIS SITE AND THE SERVICES ARE 
                      
                      COMPUTER NETWORK-BASED SERVICES, WHICH MAY BE SUBJECT TO 
                      
                      OUTAGES, INTERRUPTIONS, ATTACKS BY THIRD PARTIES AND DELAY 
                      
                      OCCURRENCES. IN SUCH AN EVENT AND SUBJECT TO THE TERMS 
                      
                      HEREOF, COMPANY SHALL USE COMMERCIALLY REASONABLE EFFORTS 
                      
                      TO REMEDY MATERIAL INTERRUPTIONS AND WILL PROVIDE 
                      
                      ADJUSTMENTS, REPAIRS AND REPLACEMENTS, WITHIN ITS CAPACITY 
                      
                      AND AT ITS DISCRETION, THAT ARE NECESSARY TO ENABLE THE SITE 
                      
                      TO PERFORM THEIR INTENDED FUNCTIONS IN A REASONABLE MANNER. 
                      
                      YOU ACKNOWLEDGE THAT COMPANY DOES NOT WARRANT THAT SUCH 
                      
                      EFFORTS WILL BE SUCCESSFUL. IF COMPANY'S EFFORTS ARE NOT 
                      
                      SUCCESSFUL, YOU MAY TERMINATE THE APPLICABLE SERVICE 
                      
                      AGREEMENT AND CEASE USING THE SITE. THE FOREGOING SHALL 
                      
                      CONSTITUTE YOUR SOLE REMEDY, AND COMPANY'S SOLE LIABILITY, IN 
                      
                      THE EVENT OF INTERRUPTION, OUTAGE OR OTHER DELAY 
                      
                      OCCURRENCES OF THE SITE. YOU WAIVE AND COVENANT NOT TO 
                      
                      ASSERT ANY CLAIMS OR ALLEGATIONS OF ANY NATURE ARISING FROM 
                      
                      OR RELATING TO YOUR USE OF THE SITE, INCLUDING, WITHOUT 
                      
                      LIMITATION, ALL CLAIMS AND ALLEGATIONS RELATING TO THE ALLEGED 
                      
                      INFRINGEMENT OF PROPRIETARY RIGHTS, THE ALLEGED INACCURACY 
                      
                      OF CONTENT, OR ALLEGATIONS THAT COMPANY HAS OR SHOULD 
                      
                      INDEMNIFY, DEFEND, OR HOLD YOU HARMLESS FROM ANY CLAIM OR 
                      
                      ALLEGATION ARISING FROM YOUR USE, REPUBLICATION OR OTHER 
                      
                      EXPLOITATION OF THE SITE. YOU USE THE SITE AT YOUR OWN RISK 
                      
                      AND NEITHER COMPANY NOR THE PARTIES WHO PROVIDE 
                      
                      INFORMATION AND MATERIALS FOR PUBLICATION WITHIN THE SITE WILL 
                      
                      BE LIABLE FOR ANY DAMAGES ARISING FROM YOUR USE OF THIS SITE. 
                      
                      YOU UNDERSTAND AND AGREE THAT ANY MATERIAL OR DATA 
                      
                      DOWNLOADED OR OTHERWISE OBTAINED THROUGH THE USE OF THE 
                      
                      SITE OR THE SERVICES IS DONE AT YOUR OWN DISCRETION AND RISK 
                      
                      AND THAT USER WILL BE SOLELY RESPONSIBLE FOR ANY DAMAGE TO 
                      
                      ITS COMPUTER SYSTEM, LOSS OF SERVICE OR LOSS OF DATA THAT 
                      
                      RESULTS FROM THE DOWNLOAD OR USE OF SUCH MATERIAL OR DATA. </p>
                    <h6>DISCLAIMER.</h6>
                    <p style="text-align:justify">EXCEPT AS EXPRESSLY SET FORTH IN THIS SECTION, COMPANY 
                      
                      SPECIFICALLY DISCLAIMS ALL REPRESENTATIONS, WARRANTIES, AND 
                      
                      CONDITIONS WHETHER EXPRESS OR IMPLIED, ARISING BY STATUTE, 
                      
                      OPERATION OF LAW, USAGE OF TRADE, COURSE OF DEALING, OR 
                      
                      OTHERWISE, INCLUDING BUT NOT LIMITED TO, WARRANTIES OR 
                      
                      CONDITIONS OF MERCHANTABILITY, FITNESS FOR A PARTICULAR 
                      
                      PURPOSE, NON-INFRINGEMENT, OR TITLE WITH RESPECT TO THE SITE 
                      
                      OR SERVICES, OR OTHER SERVICES OR GOODS PROVIDED THROUGH 
                      
                      THIS SITE. FOR THE AVOIDANCE OF DOUBT, YOU AGREE THAT 
                      
                      COMPANY DOES NOT REPRESENT OR WARRANT THAT THE SITE WILL BE 
                      
                      AVAILABLE, ACCESSIBLE, UNINTERRUPTED, TIMELY, SECURE, 
                      
                      ACCURATE, COMPLETE, OR ENTIRELY ERROR-FREE. </p>
                    <h6>8. LIMITATION OF LIABILITY.</h6>
                    <p style="text-align:justify">JOBCAPPER.COM/JobCapper LLC EXPRESSLY DISCLAIMS ANY LIABILITY 
                      
                      OR LOSS ARISING FROM OR RELATED TO THE SITE (HOWEVER ARISING, 
                      
                      INCLUDING NEGLIGENCE), INCLUDING WITHOUT LIMITATION, LIABILITY 
                      
                      OR LOSS ASSOCIATED WITH UNAUTHORIZED ACCESS TO ANY SERVER, 
                      
                      MERCHANT INTERFACES, WEBSITES, FACILITIES, OR YOUR DATA OR 
                      
                      YOUR CUSTOMER DATA (INCLUDING CREDIT CARD NUMBERS AND 
                      
                      OTHER PERSONALLY IDENTIFIABLE INFORMATION) DUE TO ACCIDENT, 
                      
                      ILLEGAL OR FRAUDULENT MEANS, INCLUDING HACKING, OR DEVICES 
                      
                      USED BY ANY THIRD PARTY, OR OTHER CAUSES BEYOND 
                      
                      JOBCAPPER.COM'S REASONABLE CONTROL.YOU EXPRESSLY AGREE 
                      
                      THAT JOBCAPPER.COM SHALL NOT BE LIABLE FOR ANY LOSS ARISING 
                      
                      FROM INFILTRATION OF THE SITE BY MEANS OF SOFTWARE VIRUSES, 
                      
                      TROJAN HORSES, WORMS, TIME BOMBS, OR ANY OTHER SOFTWARE 
                      
                      PROGRAMS, OR TECHNOLOGY DESIGNED OR INTENDED TO DISRUPT, 
                      
                      DAMAGE, INTERCEPT OR EXPROPRIATE DATA FROM THE SITE.
                      
                      AS A CONDITION OF USE OF THE SITE, YOU AGREE THAT NEITHER 
                      
                      COMPANY, NOR ANY OFFICER, AFFILIATE, DIRECTOR, SHAREHOLDER, 
                      
                      AGENT, CONTRACTOR OR EMPLOYEE OF COMPANY WILL BE LIABLE TO 
                      
                      YOU OR ANY THIRD PARTY FOR ANY DIRECT, INDIRECT, INCIDENTAL, 
                      
                      SPECIAL, PUNITIVE, OR CONSEQUENTIAL LOSS OF PROFITS, LOSS OF EARNINGS, LOSS OF BUSINESS OPPORTUNITIES, DAMAGES, EXPENSES, 
                      
                      OR COSTS RESULTING DIRECTLY OR INDIRECTLY FROM, OR 
                      
                      OTHERWISE ARISING IN CONNECTION WITH THE SITE. THE LIMITATIONS 
                      
                      SET FORTH IN THIS SECTION APPLY TO THE ACTS, OMISSIONS, 
                      
                      NEGLIGENCE, AND GROSS NEGLIGENCE OF COMPANY AND ITS 
                      
                      AFFILIATES, PARENTS, SUBSIDIARIES, CONTRACTORS, 
                      
                      SUBCONTRACTORS, OFFICERS, DIRECTORS, SHAREHOLDERS, 
                      
                      MANAGERS, EMPLOYEES, AND AGENTS, WHICH, BUT FOR THIS 
                      
                      PROVISION, WOULD GIVE RISE TO A COURSE OF ACTION IN CONTRACT, 
                      
                      OR ANY OTHER LEGAL DOCTRINE. </p>
                    <h6>LIMITATION</h6>
                    <p style="text-align:justify">EXCEPT AS OTHERWISE LIMITED, OUR LIABILITY AND THE LIABILITY OF
                      
                      OUR PARENT, SUBSIDIARIES, OFFICERS, DIRECTORS, EMPLOYEES AND 
                      
                      AGENTS TO YOU OR ANY THIRD PARTIES IN ANY CIRCUMSTANCES 
                      
                      UNDER THESE TERMS SHALL BE LIMITED TO THE LESSER OF (a) THE 
                      
                      AMOUNT YOU PAY US IN THE 30 DAYS PRIOR TO THE ACTION GIVING 
                      
                      RISE TO LIABILITY OR (b) $100. </p>
                    <h6>9. INDEMNIFICATION.</h6>
                    <p style="text-align:justify">You agree to indemnify, defend and hold harmless Company, its parents,
                      
                      subsidiaries, affiliates, directors, officers, shareholders, agents, contractors and 
                      
                      employees, from any claim or demand, including reasonable attorneys' fees and 
                      
                      court costs, made by any third party due to, arising from or out of: (a) your use of 
                      
                      the Site; (b) your breach or alleged breach of any representation, warranty or 
                      
                      other obligation; (c) your violation or alleged violation of any federal, state, 
                      
                      international or local law and any and all regulations, rules or ordinances; (d) the 
                      
                      negligence or willful misconduct by you or your employees or agents; (e) any 
                      
                      violation of the Terms; (f) your infringement of any intellectual property or other 
                      
                      legal right of any person or entity; or (g) your advertising, marketing, promotion, 
                      
                      sale, or distribution of any products or services. </p>
                    <h6>10. DISCLOSURE; FORWARD-LOOKING STATEMENTS.</h6>
                    <p style="text-align:justify">Certain statements that are not historical fact contained in the Site may constitute 
                      
                      forward-looking statements. Such statements include, without limitation, 
                      
                      statements about future financial and operating performance of Company, as 
                      
                      well as the Company's plans, strategies, partnerships, products, service markets, 
                      
                      growth prospects, successes, cost-effectiveness and security of new products or 
                      
                      services, objectives, expectations, intentions or other statements that are not 
                      
                      historical fact. Such statements are based on the then current beliefs and 
                      
                      expectations of the management of the Company, and are subject to significant 
                      
                      risks and uncertainty. Actual results may vary materially from those contained in 
                      
                      forward-looking statements based on a number of factors including, without 
                      
                      limitation, (a) dependence on increasing the Company’s user/client base (b) 
                      
                      uncertainties associated with the Company's ability to develop new products, 
                      
                      services, and technologies, (c) market acceptance of the Company's new 
                      
                      products, services, and technologies and continuing demand for the Company's 
                      
                      products, services, and technologies, (d) the impact of competitive products, 
                      
                      services, and pricing on both the Company and its clients, (e) the Company's 
                      
                      ability to execute on its objectives, plans, or strategies including, without 
                      
                      limitation, product or services development plans, the mobile business strategy 
                      
                      and the plans to develop alliances and grow its client base, (f) the industry risks 
                      
                      associated with JobCapper.com's business and operations including, without 
                      
                      limitation, illegal or improper uses of JobCapper.com, unauthorized intrusions or 
                      
                      attacks on JobCapper.com's website programming, database infrastructure 
                      
                      and/or data stored either by JobCapper or its clients, within JobCapper’s website. 
                      
                      The Company undertakes no obligation to update any forward-looking 
                      
                      statements. Nothing contained in this web site constitutes an offer to sell or 
                      
                      solicitation of an offer to buy any of the Company's securities. </p>
                    <h6>11. ACCESS TO PASSWORD PROTECTED/SECURE AREAS.</h6>
                    <p style="text-align:justify">Access to and use of password protected and/or secure areas of the Site is
                      
                      restricted to authorized users only. Unauthorized individuals attempting to access 
                      
                      these areas of the Site may be subject to prosecution. </p>
                    <h6>12. SERVICES OFFERED BY COMPANY.</h6>
                    <p style="text-align:justify">When you enroll to obtain a Service from the Company, you agree to accept the 
                      
                      services as currently offered and delivered through the website. Company does 
                      
                      not warrant that any service description or content contained in this Site is 
                      
                      accurate, current, reliable, complete, or error-free.  If you find the services to be 
                      
                      insufficient or inadequate for your needs, you may cancel, within the cancelation 
                      
                      period and receive a full refund of all monies paid.  No refund will be made after 
                      
                      the cancelation period, as detailed within the Site, has expired.  After the 
                      
                      expiration of the cancelation period, you agree to allow JobCapper.com to 
                      
                      continue billing the card you have on file for the then current monthly subscription 
                      
                      rate for the subscription level you have chosen, plus any prorated amounts for 
                      
                      plan or feature upgrades you purchase between billing periods.  Termination of 
                      
                      your JobCapper account does not obligate JobCapper to prorate any refund of 
                      
                      monies already billed and JobCapper will make no such refunds for services that 
                      
                      have been pre-paid and not yet delivered or utilized. </p>
                    <h6>13. TERMINATION & EFFECT.</h6>
                    <p style="text-align:justify">Company may terminate access to the Site, with or without cause, at any time, 
                      
                      and effective immediately. Termination shall be accompanied by a written or 
                      
                      electronic notice to you. Company shall not be liable to you or any third party for 
                      
                      termination. Should you object to any provision of the Terms or any subsequent 
                      
                      modifications thereto, your only recourse is immediately to: (a) terminate use of 
                      
                      the Site; and (b) notify Company of termination. Upon termination of access to 
                      
                      the Site, your right to use the Site shall immediately cease. </p>
                    <h6>14. PRIVACY POLICY.</h6>
                    <p style="text-align:justify">Information collected by the Site will be treated in accordance with 
                      
                      JobCapper.com's Privacy We will not sell or rent your name or contact 
                      
                      information to any 3rd party </p>
                    <h6>15. GOVERNING LAW & JURISDICTION.</h6>
                    <p style="text-align:justify">The Site is accessible in all fifty states and other countries, and each of these 
                      
                      places has laws that may differ from those of Texas and from each other. As you 
                      
                      and Company both benefit from establishing a predictable legal environment in 
                      
                      which to publish, access and use the Site, by publishing, accessing, and/or using 
                      
                      this Site, you and Company agree that all matters arising from or relating to the 
                      
                      use and operation of this Site will be governed by the laws of the State of Texas, 
                      
                      without regard to its conflicts of laws principles. You agree that all claims arising 
                      
                      from or relating to the operation or use of this Site will be heard and resolved in 
                      
                      the courts of Eastland, Texas. You consent to the personal jurisdiction of such 
                      
                      courts over any such claims, stipulate to the fairness and convenience of 
                      
                      proceeding in such courts, and covenant not to assert any objections to 
                      
                      proceeding in such courts. </p>
                    <h6>16. TRADEMARKS.</h6>
                    <p style="text-align:justify">JOBCAPPER.COM and the JobCapper logo, are trademarks of the Company, 
                      
                      and SIMPLE TOOLS FOR WORKING FOOLS are trademarks of the Company. 
                      
                      All other company and product names referenced herein are the trademarks or 
                      
                      registered trademarks of their respective holders. This list may be modified from 
                      
                      time-to-time in the Company's discretion. You shall not register or attempt to 
                      
                      register any of the Company's marks or trademarks that would reasonably be 
                      
                      deemed to be confusingly similar to any of the Company's marks or trademarks. 
                      
                      You shall comply with all standards with respect to the Company's marks and all 
                      
                      uses of the marks shall be consistent with Company standards. </p>
                    <h6>17. FORCE MAJEURE.</h6>
                    <p style="text-align:justify">Company shall not be liable for any losses arising out of the delay or interruption
                      
                      of its performance of obligations due to any acts of God, acts of civil or military 
                      
                      authorities, civil disturbances, wars, strikes or other labor disputes, fires, 
                      
                      transportation contingencies, interruptions in telecommunications, utility, Internet 
                      
                      services or network provider services, acts or omissions by a third party, 
                      
                      infiltration or disruption of the Services by a third party, or other catastrophes or 
                      
                      occurrences that are beyond Company's reasonable control.. </p>
                    <h6>18. GENERAL.</h6>
                    <p style="text-align:justify">In the event that any provision of the Terms shall, in whole or in part, be 
                      
                      determined to be invalid, unenforceable or void for any reason, such 
                      
                      determination shall affect only the portion of such provision determined to be 
                      
                      invalid, unenforceable or void, and shall not affect in any way the remainder of 
                      
                      such provision or any other provision of the Terms. Company's failure to act with 
                      
                      respect to a breach by you or others does not waive its right to act with respect to 
                      
                      subsequent or similar breaches. In the event of a conflict between statements 
                      
                      published on the website and these Terms, the latter shall govern. </p>
                  </div>
                  <div class="terms_action">
                    <div class="squaredOne">
                      <input type="checkbox" data-parsley-required data-parsley-error-message="The Terms Conditions field is required" name="terms_conditions" id="terms_conditions" <?php if($this->input->post('terms_conditions') == 'on') { echo 'checked="checked"';}?> />
                      <label for="terms_conditions"></label>
                    </div>
                    I agree with <i>Terms</i><a href="#" data-toggle="modal" data-target="#myModal">Terms</a> <?php echo form_error('terms_conditions','<p class="error">','</p>');?>
                    <div class="clear"></div>
                  </div>
                </div>
                	
                <!-- Added new for google recaptcha - Start -->
                <div style="margin-top:15px!important;">
                  <div class="g-recaptcha" data-sitekey="6LfBDYcpAAAAAJ2e9GWcez6PqbHOFjM8JaNP5pd-"></div>
                  <?php if(isset($error_message)): ?>
                      <div class="error error_message"><?php echo $error_message; ?></div>
                  <?php endif; ?>
                </div>
                <!-- Added new for google recaptcha - End -->
                
                <div class="signup_social">
                  <?php $a ='<span></span>';
				  if(isset($user_profile)) {
				 // echo anchor($logout_url,$a.'Logout From Facebook.', array('class' => 'fb_signup')).'';
				  }else {
				  
				  //echo anchor($login_url,$a.'Signup With Facebook.', array('class' => 'fb_signup')).'';
				  }						
			/*echo anchor('hauth/login/Google',$a.'Login With Google',array('class' => 'gg_signup'));						
			//echo anchor('hauth/login/Twitter',$a.'Login With Twitter.', array('class' => 'tw_signup')).'';	
			//echo anchor('hauth/login/LinkedIn',$a.'Login With LinkedIn.', array('class' => 'linkedin_signup')).'';*/ ?>
                </div>
              </div>
              <div class="clear"></div>
              <div class="top-margin clearfix">
                <div class="col-md-100 text-center">
                  <div class="spam_tag_area">
                    <div class="spam_tag_area_middle">
                      <div class="spam_tag_img"> <img src="<?php echo SITE_THEME ?>/default/assets/images/no_spam.png" alt="" /></div>
                      <div class="spam_tag_txt">We will not sell or rent your name or contact <br />
                        information to any 3rd party</div>
                    </div>
                  </div>
                  <button class="btn btn-action arrow_btn_green" type="submit">Next</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </article>
    <!-- /Article --> 
  </div>
</div>
<div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog"> 
    
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Terms & Services</h4>
      </div>
      <div class="modal-body">
        <div class="terms_details">
          <h6>1. ACKNOWLEDGEMENT AND ACCEPTANCE OF TERMS OF USE.</h6>
          <p style="text-align:justify">JobCapper.com/JobCapper LLC (the "Company"), maintains this website (the 
            
            "Site") as a service to its customers. Use of the Site or any current or future 
            
            service(s) provided to you by JobCapper (collectively the "Services"), constitutes 
            
            agreement to comply with and be bound by these terms and conditions and any 
            
            operating rules, regulations, policies, and procedures that may be modified from 
            
            time-to-time on the Site (collectively, the "Terms"). These terms govern your 
            
            access to and use of JobCapper.com, the services, and any information, 
            
            products, software, and/or features made available to you. If you are using the 
            
            Site or Services on behalf of your employer, you represent that you are 
            
            authorized to accept these Terms on your employer's behalf. In the case of any 
            
            violation of the Terms, JobCapper.com reserves the right to seek all remedies 
            
            available by contract, law and in equity for such violations. The Terms apply each 
            
            and every time you visit JobCapper.com and/or use the services made available 
            
            through the Site.  ANY VIOLATION OF THESE TERMS MAY RESULT IN THE 
            
            IMMEDIATE SUSPENSION OR TERMINATION OF YOUR ACCOUNT, AND/OR 
            
            SUCH OTHER ACTION PERMITTED IN ACCORDANCE WITH THESE TERMS 
            
            OR APPLICABLE LAW.</p>
          <h6>2. ABUSE OF SERVICES.</h6>
          <p style="text-align:justify">Accept as permitted and facilitated through the JobCapper user interface, you 
            
            agree that you will not use the JobCapper website in any manner or for any form 
            
            of Internet abuse, including but not limited to: (a) distributing, publishing, or 
            
            sending any kind of unsolicited or unwelcome email to any JobCapper 
            
            subscriber, member, user or advertiser (commonly referred to as "junk mail" or 
            
            "spam"), including, without limitation, mass promotions, unauthorized or 
            
            unsolicited commercial advertising, informational announcements and 
            
            solicitations, anywhere on the Internet; (b) posting a single article or substantially 
            
            similar articles to an excessive number of pages within any newsgroups or 
            
            discussion forums provided by JobCapper or any use of your JobCapper account 
            
            to make similar postings on any website; (c) repeated or deliberate posting of 
            
            articles that are off-topic in any such forums or groups; (d) posting commercial 
            
            advertising in any such forums or groups, unless it is specifically permitted to be 
            
            posted within that group; or (e) violating the CAN-SPAM Act.
            
            You further agree that you will not (a) utilize or manipulate the subscription 
            
            services offered by JobCapper, whether paid or complimentary, in any manner 
            
            that is not consistent and in accordance with the intended purpose and 
            
            functionality of such services; (b) utilize multiple free or paid accounts or register 
            
            with multiple email accounts or utilize any other illegitimate method to gain 
            
            access or use of services offered through the JobCapper website, which would 
            
            otherwise require payment of subscription fees. </p>
          <h6>3. ENFORCEMENT.</h6>
          <p style="text-align:justify">Company reserves the right and has absolute discretion to enforce the Terms.
            
            Company may, in its sole discretion, immediately terminate or suspend the 
            
            Services and/or access to this Site, if it determines that your services, offerings 
            
            or activities violate the Terms. Without limitation, Company also reserves the 
            
            right to cooperate with appropriate law enforcement agencies to assist in the 
            
            investigation and prosecution of any illegal conduct. If you want to report any 
            
            violations of these guidelines, please contact supportjc@JobCapper.com.</p>
          <h6>4. MODIFICATIONS TO THE SITE.</h6>
          <p style="text-align:justify">Company reserves the right to amend the Terms and modify or discontinue all or 
            
            part of the Site, temporarily or permanently, with or without notice, and is not 
            
            obligated to support or update the Site. The amended Terms shall automatically 
            
            become effective immediately after they are initially posted on this Site. Your 
            
            continued use of the Site after the posting of the amended Terms on the Site 
            
            constitutes your affirmative: (a) acknowledgment of the Terms and its 
            
            modifications; and (b) agreement to abide and be bound by the Terms, as 
            
            amended. Should you object to any modifications of the Terms, your only 
            
            recourse is to immediately: (a) terminate use of the Site and/or Services; and (b) 
            
            notify Company of termination.</p>
          <h6>5. LINKS TO THIRD PARTY SITES ARE NOT ENDORSEMENTS.</h6>
          <p style="text-align:justify">The Site may contain links to third-party web sites. The linked sites are not under 
            
            the control of Company, and Company is not responsible for the contents or 
            
            policies of any linked site. Company provides these links as a convenience only, 
            
            and a link does not imply endorsement of, sponsorship of, or affiliation with the 
            
            linked site by Company. JobCapper member and/or advertiser websites, linked 
            
            within JobCapper, are owned and operated by independent retailers or service 
            
            providers, and therefore, Company cannot ensure that you will be satisfied with 
            
            their products, services or practices. You should make whatever investigation 
            
            you feel necessary or appropriate before proceeding with any transaction with 
            
            any of these third parties. </p>
          <h6>6. INTELLECTUAL PROPERTY RIGHTS.</h6>
          <p style="text-align:justify">The Site is proprietary to Company. All the text, images, marks, logos and other 
            
            content of the Site ("Site Content") is proprietary to Company or to third parties 
            
            from whom Company has obtained permission. Company authorizes you to view, 
            
            download, and print the Site Content provided that: (a) you may only do so for 
            
            your own personal and non-commercial use; (b) you may not copy, publish or 
            
            redistribute any Site Content; (c) you may not modify Site Content; (d) you may 
            
            not remove any copyright, trademark, or other proprietary notices that have been 
            
            placed in the Site Content by Company. Except as expressly permitted above, 
            
            reproduction or redistribution of the Site Content, or any portion of the Site 
            
            Content, is strictly prohibited without the prior written permission of Company. To 
            
            request permission, you may contact Company at supportjc@JobCapper.com. 
            
            You represent and warrant that your use of Site Content will be consistent with 
            
            this license and will not infringe or violate the rights of any other party or breach 
            
            any contract or legal duty to any other parties. </p>
          <h6>7. WARRANTY.</h6>
          <p style="text-align:justify">THIS SITE IS PROVIDED ON AN "AS IS", "AS AVAILABLE" BASIS. NEITHER 
            
            COMPANY, NOR ITS PARENT CORPORATION, REPRESENTS OR 
            
            WARRANTS THAT THE SITE WILL BE AVAILABLE, ACCESSIBLE, 
            
            UNINTERRUPTED, TIMELY, SECURE, ACCURATE, COMPLETE, ENTIRELY 
            
            ERROR-FREE OR VIRUS FREE NOR DOES COMPANY MAKE ANY 
            
            WARRANTY AS TO THE RESULTS THAT MAY BE OBTAINED FROM THE 
            
            USE OF THE SITE OR AS TO THE ACCURACY OR RELIABILITY OF ANY 
            
            CONTENT OR ANY INFORMATION OR PRODUCTS OBTAINED THROUGH 
            
            THE SITE OR THAT DEFECTS IN THE SITE WILL BE CORRECTED. YOU 
            
            EXPRESSLY ACKNOWLEDGE THAT THIS SITE AND THE SERVICES ARE 
            
            COMPUTER NETWORK-BASED SERVICES, WHICH MAY BE SUBJECT TO 
            
            OUTAGES, INTERRUPTIONS, ATTACKS BY THIRD PARTIES AND DELAY 
            
            OCCURRENCES. IN SUCH AN EVENT AND SUBJECT TO THE TERMS 
            
            HEREOF, COMPANY SHALL USE COMMERCIALLY REASONABLE EFFORTS 
            
            TO REMEDY MATERIAL INTERRUPTIONS AND WILL PROVIDE 
            
            ADJUSTMENTS, REPAIRS AND REPLACEMENTS, WITHIN ITS CAPACITY 
            
            AND AT ITS DISCRETION, THAT ARE NECESSARY TO ENABLE THE SITE 
            
            TO PERFORM THEIR INTENDED FUNCTIONS IN A REASONABLE MANNER. 
            
            YOU ACKNOWLEDGE THAT COMPANY DOES NOT WARRANT THAT SUCH 
            
            EFFORTS WILL BE SUCCESSFUL. IF COMPANY'S EFFORTS ARE NOT 
            
            SUCCESSFUL, YOU MAY TERMINATE THE APPLICABLE SERVICE 
            
            AGREEMENT AND CEASE USING THE SITE. THE FOREGOING SHALL 
            
            CONSTITUTE YOUR SOLE REMEDY, AND COMPANY'S SOLE LIABILITY, IN 
            
            THE EVENT OF INTERRUPTION, OUTAGE OR OTHER DELAY 
            
            OCCURRENCES OF THE SITE. YOU WAIVE AND COVENANT NOT TO 
            
            ASSERT ANY CLAIMS OR ALLEGATIONS OF ANY NATURE ARISING FROM 
            
            OR RELATING TO YOUR USE OF THE SITE, INCLUDING, WITHOUT 
            
            LIMITATION, ALL CLAIMS AND ALLEGATIONS RELATING TO THE ALLEGED 
            
            INFRINGEMENT OF PROPRIETARY RIGHTS, THE ALLEGED INACCURACY 
            
            OF CONTENT, OR ALLEGATIONS THAT COMPANY HAS OR SHOULD 
            
            INDEMNIFY, DEFEND, OR HOLD YOU HARMLESS FROM ANY CLAIM OR 
            
            ALLEGATION ARISING FROM YOUR USE, REPUBLICATION OR OTHER 
            
            EXPLOITATION OF THE SITE. YOU USE THE SITE AT YOUR OWN RISK 
            
            AND NEITHER COMPANY NOR THE PARTIES WHO PROVIDE 
            
            INFORMATION AND MATERIALS FOR PUBLICATION WITHIN THE SITE WILL 
            
            BE LIABLE FOR ANY DAMAGES ARISING FROM YOUR USE OF THIS SITE. 
            
            YOU UNDERSTAND AND AGREE THAT ANY MATERIAL OR DATA 
            
            DOWNLOADED OR OTHERWISE OBTAINED THROUGH THE USE OF THE 
            
            SITE OR THE SERVICES IS DONE AT YOUR OWN DISCRETION AND RISK 
            
            AND THAT USER WILL BE SOLELY RESPONSIBLE FOR ANY DAMAGE TO 
            
            ITS COMPUTER SYSTEM, LOSS OF SERVICE OR LOSS OF DATA THAT 
            
            RESULTS FROM THE DOWNLOAD OR USE OF SUCH MATERIAL OR DATA. </p>
          <h6>DISCLAIMER.</h6>
          <p style="text-align:justify">EXCEPT AS EXPRESSLY SET FORTH IN THIS SECTION, COMPANY 
            
            SPECIFICALLY DISCLAIMS ALL REPRESENTATIONS, WARRANTIES, AND 
            
            CONDITIONS WHETHER EXPRESS OR IMPLIED, ARISING BY STATUTE, 
            
            OPERATION OF LAW, USAGE OF TRADE, COURSE OF DEALING, OR 
            
            OTHERWISE, INCLUDING BUT NOT LIMITED TO, WARRANTIES OR 
            
            CONDITIONS OF MERCHANTABILITY, FITNESS FOR A PARTICULAR 
            
            PURPOSE, NON-INFRINGEMENT, OR TITLE WITH RESPECT TO THE SITE 
            
            OR SERVICES, OR OTHER SERVICES OR GOODS PROVIDED THROUGH 
            
            THIS SITE. FOR THE AVOIDANCE OF DOUBT, YOU AGREE THAT 
            
            COMPANY DOES NOT REPRESENT OR WARRANT THAT THE SITE WILL BE 
            
            AVAILABLE, ACCESSIBLE, UNINTERRUPTED, TIMELY, SECURE, 
            
            ACCURATE, COMPLETE, OR ENTIRELY ERROR-FREE. </p>
          <h6>8. LIMITATION OF LIABILITY.</h6>
          <p style="text-align:justify">JOBCAPPER.COM/JobCapper LLC EXPRESSLY DISCLAIMS ANY LIABILITY 
            
            OR LOSS ARISING FROM OR RELATED TO THE SITE (HOWEVER ARISING, 
            
            INCLUDING NEGLIGENCE), INCLUDING WITHOUT LIMITATION, LIABILITY 
            
            OR LOSS ASSOCIATED WITH UNAUTHORIZED ACCESS TO ANY SERVER, 
            
            MERCHANT INTERFACES, WEBSITES, FACILITIES, OR YOUR DATA OR 
            
            YOUR CUSTOMER DATA (INCLUDING CREDIT CARD NUMBERS AND 
            
            OTHER PERSONALLY IDENTIFIABLE INFORMATION) DUE TO ACCIDENT, 
            
            ILLEGAL OR FRAUDULENT MEANS, INCLUDING HACKING, OR DEVICES 
            
            USED BY ANY THIRD PARTY, OR OTHER CAUSES BEYOND 
            
            JOBCAPPER.COM'S REASONABLE CONTROL.YOU EXPRESSLY AGREE 
            
            THAT JOBCAPPER.COM SHALL NOT BE LIABLE FOR ANY LOSS ARISING 
            
            FROM INFILTRATION OF THE SITE BY MEANS OF SOFTWARE VIRUSES, 
            
            TROJAN HORSES, WORMS, TIME BOMBS, OR ANY OTHER SOFTWARE 
            
            PROGRAMS, OR TECHNOLOGY DESIGNED OR INTENDED TO DISRUPT, 
            
            DAMAGE, INTERCEPT OR EXPROPRIATE DATA FROM THE SITE.
            
            AS A CONDITION OF USE OF THE SITE, YOU AGREE THAT NEITHER 
            
            COMPANY, NOR ANY OFFICER, AFFILIATE, DIRECTOR, SHAREHOLDER, 
            
            AGENT, CONTRACTOR OR EMPLOYEE OF COMPANY WILL BE LIABLE TO 
            
            YOU OR ANY THIRD PARTY FOR ANY DIRECT, INDIRECT, INCIDENTAL, 
            
            SPECIAL, PUNITIVE, OR CONSEQUENTIAL LOSS OF PROFITS, LOSS OF EARNINGS, LOSS OF BUSINESS OPPORTUNITIES, DAMAGES, EXPENSES, 
            
            OR COSTS RESULTING DIRECTLY OR INDIRECTLY FROM, OR 
            
            OTHERWISE ARISING IN CONNECTION WITH THE SITE. THE LIMITATIONS 
            
            SET FORTH IN THIS SECTION APPLY TO THE ACTS, OMISSIONS, 
            
            NEGLIGENCE, AND GROSS NEGLIGENCE OF COMPANY AND ITS AFFILIATES, PARENTS, SUBSIDIARIES, CONTRACTORS, 
            
            SUBCONTRACTORS, OFFICERS, DIRECTORS, SHAREHOLDERS, 
            
            MANAGERS, EMPLOYEES, AND AGENTS, WHICH, BUT FOR THIS 
            
            PROVISION, WOULD GIVE RISE TO A COURSE OF ACTION IN CONTRACT, 
            
            OR ANY OTHER LEGAL DOCTRINE. </p>
          <h6>LIMITATION</h6>
          <p style="text-align:justify">EXCEPT AS OTHERWISE LIMITED, OUR LIABILITY AND THE LIABILITY OF
            
            OUR PARENT, SUBSIDIARIES, OFFICERS, DIRECTORS, EMPLOYEES AND 
            
            AGENTS TO YOU OR ANY THIRD PARTIES IN ANY CIRCUMSTANCES 
            
            UNDER THESE TERMS SHALL BE LIMITED TO THE LESSER OF (a) THE 
            
            AMOUNT YOU PAY US IN THE 30 DAYS PRIOR TO THE ACTION GIVING 
            
            RISE TO LIABILITY OR (b) $100. </p>
          <h6>9. INDEMNIFICATION.</h6>
          <p style="text-align:justify">You agree to indemnify, defend and hold harmless Company, its parents,
            
            subsidiaries, affiliates, directors, officers, shareholders, agents, contractors and 
            
            employees, from any claim or demand, including reasonable attorneys' fees and 
            
            court costs, made by any third party due to, arising from or out of: (a) your use of 
            
            the Site; (b) your breach or alleged breach of any representation, warranty or 
            
            other obligation; (c) your violation or alleged violation of any federal, state, 
            
            international or local law and any and all regulations, rules or ordinances; (d) the 
            
            negligence or willful misconduct by you or your employees or agents; (e) any 
            
            violation of the Terms; (f) your infringement of any intellectual property or other 
            
            legal right of any person or entity; or (g) your advertising, marketing, promotion, 
            
            sale, or distribution of any products or services. </p>
          <h6>10. DISCLOSURE; FORWARD-LOOKING STATEMENTS.</h6>
          <p style="text-align:justify">Certain statements that are not historical fact contained in the Site may constitute 
            
            forward-looking statements. Such statements include, without limitation, 
            
            statements about future financial and operating performance of Company, as 
            
            well as the Company's plans, strategies, partnerships, products, service markets, 
            
            growth prospects, successes, cost-effectiveness and security of new products or 
            
            services, objectives, expectations, intentions or other statements that are not 
            
            historical fact. Such statements are based on the then current beliefs and 
            
            expectations of the management of the Company, and are subject to significant 
            
            risks and uncertainty. Actual results may vary materially from those contained in 
            
            forward-looking statements based on a number of factors including, without 
            
            limitation, (a) dependence on increasing the Company’s user/client base (b) 
            
            uncertainties associated with the Company's ability to develop new products, 
            
            services, and technologies, (c) market acceptance of the Company's new 
            
            products, services, and technologies and continuing demand for the Company's 
            
            products, services, and technologies, (d) the impact of competitive products, 
            
            services, and pricing on both the Company and its clients, (e) the Company's 
            
            ability to execute on its objectives, plans, or strategies including, without 
            
            limitation, product or services development plans, the mobile business strategy 
            
            and the plans to develop alliances and grow its client base, (f) the industry risks 
            
            associated with JobCapper.com's business and operations including, without 
            
            limitation, illegal or improper uses of JobCapper.com, unauthorized intrusions or 
            
            attacks on JobCapper.com's website programming, database infrastructure 
            
            and/or data stored either by JobCapper or its clients, within JobCapper’s website. 
            
            The Company undertakes no obligation to update any forward-looking 
            
            statements. Nothing contained in this web site constitutes an offer to sell or 
            
            solicitation of an offer to buy any of the Company's securities. </p>
          <h6>11. ACCESS TO PASSWORD PROTECTED/SECURE AREAS.</h6>
          <p style="text-align:justify">Access to and use of password protected and/or secure areas of the Site is
            
            restricted to authorized users only. Unauthorized individuals attempting to access 
            
            these areas of the Site may be subject to prosecution. </p>
          <h6>12. SERVICES OFFERED BY COMPANY.</h6>
          <p style="text-align:justify">When you enroll to obtain a Service from the Company, you agree to accept the 
            
            services as currently offered and delivered through the website. Company does 
            
            not warrant that any service description or content contained in this Site is 
            
            accurate, current, reliable, complete, or error-free.  If you find the services to be 
            
            insufficient or inadequate for your needs, you may cancel, within the cancelation 
            
            period and receive a full refund of all monies paid.  No refund will be made after 
            
            the cancelation period, as detailed within the Site, has expired.  After the 
            
            expiration of the cancelation period, you agree to allow JobCapper.com to 
            
            continue billing the card you have on file for the then current monthly subscription 
            
            rate for the subscription level you have chosen, plus any prorated amounts for 
            
            plan or feature upgrades you purchase between billing periods.  Termination of 
            
            your JobCapper account does not obligate JobCapper to prorate any refund of 
            
            monies already billed and JobCapper will make no such refunds for services that 
            
            have been pre-paid and not yet delivered or utilized. </p>
          <h6>13. TERMINATION & EFFECT.</h6>
          <p style="text-align:justify">Company may terminate access to the Site, with or without cause, at any time, 
            
            and effective immediately. Termination shall be accompanied by a written or 
            
            electronic notice to you. Company shall not be liable to you or any third party for 
            
            termination. Should you object to any provision of the Terms or any subsequent 
            
            modifications thereto, your only recourse is immediately to: (a) terminate use of 
            
            the Site; and (b) notify Company of termination. Upon termination of access to 
            
            the Site, your right to use the Site shall immediately cease. </p>
          <h6>14. PRIVACY POLICY.</h6>
          <p style="text-align:justify">Information collected by the Site will be treated in accordance with 
            
            JobCapper.com's Privacy Policy. We will not sell or rent your name or contact 
            
            information to any 3rd party </p>
          <h6>15. GOVERNING LAW & JURISDICTION.</h6>
          <p style="text-align:justify">The Site is accessible in all fifty states and other countries, and each of these 
            
            places has laws that may differ from those of Texas and from each other. As you 
            
            and Company both benefit from establishing a predictable legal environment in 
            
            which to publish, access and use the Site, by publishing, accessing, and/or using 
            
            this Site, you and Company agree that all matters arising from or relating to the 
            
            use and operation of this Site will be governed by the laws of the State of Texas, 
            
            without regard to its conflicts of laws principles. You agree that all claims arising 
            
            from or relating to the operation or use of this Site will be heard and resolved in 
            
            the courts of Eastland, Texas. You consent to the personal jurisdiction of such 
            
            courts over any such claims, stipulate to the fairness and convenience of 
            
            proceeding in such courts, and covenant not to assert any objections to 
            
            proceeding in such courts. </p>
          <h6>16. TRADEMARKS.</h6>
          <p style="text-align:justify">JOBCAPPER.COM and the JobCapper logo, are trademarks of the Company, 
            
            and SIMPLE TOOLS FOR WORKING FOOLS are trademarks of the Company. 
            
            All other company and product names referenced herein are the trademarks or 
            
            registered trademarks of their respective holders. This list may be modified from 
            
            time-to-time in the Company's discretion. You shall not register or attempt to 
            
            register any of the Company's marks or trademarks that would reasonably be 
            
            deemed to be confusingly similar to any of the Company's marks or trademarks. 
            
            You shall comply with all standards with respect to the Company's marks and all 
            
            uses of the marks shall be consistent with Company standards. </p>
          <h6>17. FORCE MAJEURE.</h6>
          <p style="text-align:justify">Company shall not be liable for any losses arising out of the delay or interruption
            
            of its performance of obligations due to any acts of God, acts of civil or military 
            
            authorities, civil disturbances, wars, strikes or other labor disputes, fires, 
            
            transportation contingencies, interruptions in telecommunications, utility, Internet 
            
            services or network provider services, acts or omissions by a third party, 
            
            infiltration or disruption of the Services by a third party, or other catastrophes or 
            
            occurrences that are beyond Company's reasonable control.. </p>
          <h6>18. GENERAL.</h6>
          <p style="text-align:justify">In the event that any provision of the Terms shall, in whole or in part, be 
            
            determined to be invalid, unenforceable or void for any reason, such 
            
            determination shall affect only the portion of such provision determined to be 
            
            invalid, unenforceable or void, and shall not affect in any way the remainder of 
            
            such provision or any other provision of the Terms. Company's failure to act with 
            
            respect to a breach by you or others does not waive its right to act with respect to 
            
            subsequent or similar breaches. In the event of a conflict between statements 
            
            published on the website and these Terms, the latter shall govern. </p>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<script>
jQuery(document).ready(function(){
	$('#signup').parsley();
  $('#useremail').on('focusout', function(){
    $('#useremail').val($('#useremail').val().trim());
  });
  
  $('#conform-email').on('focusout', function(){
    $('#conform-email').val($('#conform-email').val().trim());
  });
});

    function sendCode()
    {
      var useremail = $('#useremail').val();
      useremail = useremail.trim();
      if (useremail !== '') {
            var re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            if (re.test(useremail)) {
                $.ajax({
                    type: "POST",
                    url:  "<?php echo site_url('signup/getleads');?>",
                    data: {},
                    success: function(resp){
                        $('#myModal_2').html(resp).modal();
                        $('.modal-dialog').css();
                    }
                });
            } else {
                alert('Please enter valid Email');
            }
      } else {
        alert('Please enter the Email Id to send the verification code');
      }
    }
</script>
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
<!-- /container --> 
