<div class="JobCrapperContactDetail">
  <h3 class="subtitle">Address</h3>
  <div class="greybg JobCrapperPhoneDetails ">
    <div class="clearfix">
      <div class="col-md-100 col-xs-100">
        <div id="address_msg">
          <?php
                                 if(!empty($PersonAddresses)){
                                 $countnumaddi=0;
                                $j=$countnumaddi;
                                     foreach($PersonAddresses as $person_add){
                                 //echo '<pre>';print_r($person_add);?>
          <div id="add_<?php echo $countnumaddi ?>" class="clas_colrmd col-md-100 PhoneNumberOuter">
           
            <div class="col-md-20 PhoneNumber">
            
              <?php echo $person_add['AddressLine1'] ?></div>
            <div class=" col-md-20 PhoneNumber">
             
              <?php echo $person_add['City'] ?></div>
            <div class="col-md-10 PhoneNumber">
          
              <?php echo $person_add['State'] ?></div>
            <div class="col-md-45">
              <div class="col-md-30 PhoneNumber">
               
                <?php echo $person_add['Zip'] ?></div>
              <div class="col-md-50 PhoneNumber">
                
                <?php echo $person_add['AddressType'] ?></div>
            
            </div>
          </div>
          <?php 
                                 $countnumaddi++;
                                 
                                  } } 
                                 
                                 // echo '<pre>';print_r($countnum);die;
                                 
                                 ?>
        </div>
      </div>
    </div>    
  </div>
</div>
