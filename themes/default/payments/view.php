<?php include 'paymentJS.php';?>

<div id="add_venderpage">
  <div class=" container" id="jobCapperPaymentView">
    <div class="row small_row">
      <h3 style="display:none;" class="title"><?php echo $title;?> </h3>
      <div class="col-md-100">
        <div class="top-margin clearfix read_only_row">
          <div class="col-md-50 text-right read_only_data">Job Number:</div>
          <div class="col-md-50 read_only_data"> <?php echo $paymentData[0]['JobPreset']."-".$paymentData[0]['JobNumber'];?> </div>
        </div>
        <div class="top-margin clearfix read_only_row">
          <div class="col-md-50 text-right read_only_data">Date:</div>
          <div class="col-md-50 read_only_data"> <?php echo mdate($this->config->item('dateFormatString'),strtotime($paymentData[0]['Date']));?></div>
        </div>
        <div class="top-margin clearfix read_only_row"> 
          <div class="col-md-50 text-right read_only_data">Amount:</div>
          <div class="col-md-50 read_only_data">$<?php echo $paymentData[0]['Amount'];?></div>
        </div>
        <div class="top-margin clearfix read_only_row">
          <div class="col-md-50 text-right">Check #:</div>
          <div class="col-md-50 read_only_data"><?php echo $paymentData[0]['CheckNum'] ?></div>
        </div>
        
        <!--End first col--> 
        <!--second col-->
        
        <div class="top-margin clearfix read_only_row">
          <div class="col-md-50 text-right read_only_data">Direction:</div>
          <div class="col-md-50 read_only_data">
            <?php 
$DirectionType = $this->config->item('DirectionType');
foreach($DirectionType as $key=>$value) { 
$selectedDirectionType = '';
if(isset($paymentData[0]['Direction']) && $paymentData[0]['Direction']!="" && $paymentData[0]['Direction']==$key) {
echo $selectedDirectionType = $value;
}
}?>
          </div>
        </div>
        <div class="top-margin clearfix read_only_row">
          <div class="col-md-50 text-right read_only_data">Recipient Type:</div>
          <div class="col-md-50 read_only_data"> <?php echo $recipent_type;?> </div>
        </div>
        <div class="top-margin clearfix read_only_row">
          <div class="col-md-50 text-right read_only_data">Recipient Name:</div>
          <div class="col-md-50 read_only_data"> <?php echo $recipent_type_name;?> </div>
        </div>
        <div class="top-margin clearfix read_only_row">
          <div class="col-md-50 text-right read_only_data">Note:</div>
          <div class="col-md-50 read_only_data"><?php echo $paymentData[0]['Note'] ?></div>
        </div>
        
        <!--End Second col--> 
      </div>
    </div>
    
    <div class="row top-margin">
      <div class="col-lg-100 text-center top-margin">
        <?php  if(check_privileges('edit-payment')==true){ 
	$PaymentID=$paymentData[0]['PaymentID'];
?>
        <a href="javascript:void(0);"  onclick="edit_payment_section(<?php echo $PaymentID?>)" class="btn greenbtn">Edit</a>
        <?php } ?>
        <button class="btn redbtn" type="button" onclick="hideRightSlide();">Close</button>
      </div>
    </div>
  </div>
  <div class="container text-center"></div>
</div>
