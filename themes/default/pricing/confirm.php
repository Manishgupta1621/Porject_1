<div class="container text-center" id="loginpage"> 
    <div class="col-md-100 col-md-offset-0 col-sm-offset-0 signup_area">
    <div class="panel">
      <div class="panel-body">
       
        
        <div class="last_con_box">
        <h3 class="main_title">confirmation receipt</h3>
        <p class="regular">Thanks for using JobCapper!  We appreciate your use of our product which has served as an easy tool for businesses weather managing your jobs
          or preparing for taxes.  Our goal, to help you grow your business and make life easier in knowing exacly where you are at in any given point of time.  Let us know
          any feedback and let us help you!</p>          
          <div class="paymnent_info">          
             <h4>Payment Information</h4>			 
              <div class="payment_row">             
               <label>Key package Amount:</label>$<?php echo $KeyAvaiblePrice;?> USD
             </div>			 
			 <div class="payment_row">             
               <label>Location package Amount:</label>$<?php echo $LocationLimitPrice;?> USD
             </div>             
             <div class="payment_row">             
               <label><b>Total:</b></label><b>$<?php echo $TotalPrice;?>USD </b>
             </div>
             <a href="<?php echo site_url('company-settings');?>" class="last_step_con">Continue</a>
          </div>
      </div></div>
    </div>  
</div>
</div>