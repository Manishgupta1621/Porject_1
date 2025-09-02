<?php include('clientJS.php');?>
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/jquery-1.8.0.min.js"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskedinput.min.js" type="text/javascript"></script>
<script type="text/javascript">
$(function(){			
$("#phone_number").mask("(999)-999-9999");			
});
</script>

<div id="add_clientpage">
  <div class="container"> 
    <!--Search Client-->
    <div class="col-md-100 col-md-offset-0 col-sm-offset-2">
      <hr>
      <?php
echo validation_errors('<p class="error">');
echo '<p class="succeess">' .$this->session->flashdata('success_msg').'</p>';
?>
      <form name="form1" method="post" action="<?php echo base_url();?>edit-client/<?php echo $clientDetails[0]['ClientID'] ?>" class="small_row_release">
        <input type="hidden" name="addressID" value="<?php echo $clientDetails[0]['addressID'] ?>">
        <input type="hidden" id="ClientID" name="ClientID" value="<?php echo $clientDetails[0]['ClientID'] ?>">
        <div class="row">
          <h3 class="title">View Client Details</h3>
          <div class="col-md-70 col-md-offset-15 col-sm-80 col-sm-offset-10 col-xs-100 col-xs-offset-0">
            <div class="col-md-50 col-sm-50 col-xs-100"> 
              <!--first col-->
              <div class="top-margin clearfix">
                <label class="col-md-100 full_label">First Name: </label>
                <div class="col-md-100"><?php echo $clientDetails[0]['FirstName']." ".$clientDetails[0]['LastName'] ?> </div>
              </div>
              <div class="top-margin clearfix">
                <label class="col-md-100 full_label">Email: </label>
                <div class="col-md-100"><?php echo $clientDetails[0]['Email'] ?></div>
              </div>
              <div class="top-margin clearfix">
                <label class="col-md-100 full_label">Address: </label>
                <div class="col-md-100"><?php echo $clientDetails[0]['AddressLine1'] ?><br>
                  <?php if($clientDetails[0]['AddressLine2']!="" ) {echo $clientDetails[0]['AddressLine2']."<br>";} ?>
                  <?php echo $clientDetails[0]['City']."," ?> <?php echo $clientDetails[0]['State']."," ?> <?php echo $clientDetails[0]['Zip'] ?></div>
              </div>
            </div>
            <!--End first col--> 
            <!--End second col-->
            <div class="col-md-50 col-sm-50 col-xs-100"> 
              <div class="top-margin clearfix">
                <label class="col-md-100 full_label">Phone Numbers:</label>
                <div class="col-md-100"> 
                  <!--start phone number-->
                  <?php if(isset($clientPhoneDetails) && is_array($clientPhoneDetails) && count($clientPhoneDetails)>0 && isset($clientPhoneDetails[0]['phoneID'])) { ?>
                  <?php
if(!empty($clientPhoneDetails[0]['phoneID'])){
$i=1;
$countnum='';
 foreach($clientPhoneDetails as $phone_num){
?>
                  (<?php echo $phone_num['AreaCode'] ?>)- <?php echo $phone_num['Number'] ?> <?php echo $phone_num['PhoneType'] ?>
                  <?php 
$countnum = $i; 
$i++; } $countnum = $countnum+1; } 									
?>
                </div>
              </div>
              
              
              <div class="top-margin clearfix">
                <label class="col-md-100 full_label">Note:</label>
                <div class="col-md-100"> <?php echo $clientDetails[0]['Note'] ?></div>
              </div>
            </div>
          </div>
          <div class="rowsep"></div>
          <div class="col-lg-100 text-center">
            <?php  if(check_privileges('edit-client')==true){ ?>
            <a href="<?php echo site_url('edit-client/'.$clientDetails[0]['ClientID']);?>" class="btn greenbtn">Edit</a>
            <?php } ?>
            <button class="btn redbtn" type="button" >Back</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
<?php } ?>
