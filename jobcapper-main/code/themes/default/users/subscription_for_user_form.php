<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Edit Subscription</title>
<link href="<?php echo SITE_THEME;?>default/assets/css/parsley.css" rel="stylesheet" type="text/css" />
</head>

<body>





<form method="post" name="useradd_subscription" id="useradd_subscription" >
  <center>
  <div class="form-group">
  <p>
    <label for="user"> <h4><?php echo 'Subscription for '.$_POST["Username"]; ?></h4> </label>
  </p>
  <p>
    <label for="user"> <h5 style="color:blue; "><i>Editing the subscription will override the current subscription</i></h5> </label>
  </p>
  </div> </center>
  
  <div class="form-group">
    <label for="keys">Keys: <?php echo $userTotalKey; ?></label>
    <input type="text" class="form-control" data-parsley-required data-parsley-error-message="The Key is required" data-parsley-type="number" id="keys_subscription" name="keys">
  </div>
  
  <div class="form-group">
    <label for="location">Location: <?php echo $userTotalLocation; ?></label>
    <input type="text" class="form-control" data-parsley-required data-parsley-error-message="The Location is required" id="location_subscription" name="location">
  </div>
  
  <div class="form-group">
    <label for="location">End Date: <?php echo (isset($userLastSubscription[0]["EndDate"]) && $userLastSubscription[0]["EndDate"]!='')?date('m/d/Y',strtotime($userLastSubscription[0]["EndDate"])):''; ?></label>
    <input type="text" class="form-control" data-parsley-required data-parsley-error-message="The End date is required" id="enddate_subscription" name="enddate" >
  </div>
  
  <input type="hidden" class="form-control" id="username" name="username" value="<?php echo $_POST["Username"];?>">
  <input type="hidden" class="form-control" id="userid" name="userid" value="<?php echo $_POST["userid"];?>">
  
  <button type="button" onclick="saveUserSubscription()" class="btn btn-default greenbtn btn-large" >Submit</button> &nbsp;&nbsp; 
<button type="button" data-dismiss="modal" class="btn btn-default redbtn btn-large" >Cancel</button> 
</form>


</body>

</html>