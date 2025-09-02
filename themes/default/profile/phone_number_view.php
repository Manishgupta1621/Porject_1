<div class="JobCrapperContactDetail">
  <h3 class="subtitle">Phone Numbers</h3>
  <div class="greybg JobCrapperPhoneDetails">
    <div class="clearfix">
      <div class="row">
        <div class="col-md-100 col-xs-100">
          <div id="msg">
            <?php
			if(!empty($UserPhoneData[0]['phoneID'])){
			$i=1;
			$countnum='';
			 foreach($UserPhoneData as $phone_num){
		?>
            <div id="phone_<?php echo $i ?>" class="clas_colrmd col-md-100 PhoneNumberOuter">
             
              <div class=" col-md-35 PhoneNumber">
                
                (<?php echo $phone_num['AreaCode'] ?>)-<?php echo $phone_num['Number'] ?> </div>
              <div class="col-md-50 PhoneNumber">
              
                <?php echo $phone_num['PhoneType'] ?> </div>
             
            </div>
            <?php 

$countnum = $i; 
$i++; } $countnum = $countnum+1; }  ?>
          </div>
        </div>
      </div>
    </div>
    
  </div>
</div>
