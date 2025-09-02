<div class="container text-center" id="loginpage"> 
    <div class="col-md-100 col-md-offset-0 col-sm-offset-0 signup_area">
    <div class="panel">
      <div class="panel-body">
         <ul class="top_steps">
          <li class="done"><a href="#"><span class="number">1</span>
            <div class="step_name"><span>Step one</span>Signup</div>
            </a></li>
          <li class="done"><a href="#"> <span class="number">2</span>
            <div class="step_name"><span>Step two</span>Verify</div>
            </a></li>
          <li class="done"><a href="#"> <span class="number">3</span>
            <div class="step_name"><span>Step three</span>complete profile</div>
            </a></li>
          <li class="done"><a href="#"><span class="number">4</span>
            <div class="step_name"><span>Step four</span>Plans & Payment</div>
            </a></li>
         
          <li class="active"><a href="#"><span class="number">5</span>
            <div class="step_name"><span>Step six</span>Confirmation</div>
            </a></li>
        </ul>
        
        <div class="last_con_box">
        <h3 class="main_title">confirmation recipient</h3>
        <p class="regular">Lorem ipsum dolor sit amet, consectetur adipiscing elit. $ 100.00  turpis ut sodales blandit, eros mi bibendum felis, a vulputate enim felis ac 
          tortor. Integer venenatis magna nec risus condimentum sollicitudin. Integer id tincidunt elit. Suspendisse potenti. Mauris porttitor, ipsum at sodales scelerisque lorem metus lobortis orci, eu interdum orci ligula quis mauris. Proin ligula ligula, consequat quis ipsum sit amet.</p>
          
       
          
               
          <div class="paymnent_info">          
             <h4>Payment Information</h4>			 
             <div class="payment_row">
                <label>Plan Amount:</label>$<?php echo $userPlanPrice;?> USD
             </div>
			   <div class="payment_row">             
               <label>Key package Amount:</label>$<?php echo $KeyAvaiblePrice;?> USD
             </div>			 
			 <div class="payment_row">             
               <label>Location package Amount:</label>$<?php echo $LocationLimitPrice;?> USD
             </div>             
             <div class="payment_row">             

               <label><b>Total:</b></label><b>$<?php echo $TotalPrice;?>USD </b>
             </div>
             <a href="<?php echo site_url('profile');?>" class="last_step_con">Continue</a>
          </div>
      </div>
    </div>  
</div>
</div>