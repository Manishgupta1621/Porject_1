		 <?php 
$facebook_link_http = strpos($profileInfo['Facebook'], 'http');
$linkedin_link_http = strpos($profileInfo['LinkedIn'], 'http');
$twitter_link_http = strpos($profileInfo['Twitter'], 'http');
$google_plus_link_http = strpos($profileInfo['GooglePlus'], 'http');
$faceBookLink = $profileInfo['Facebook'];
$twitterLink = $profileInfo['Twitter'];
$linkedinLink = $profileInfo['LinkedIn'];
$googlePlusLink = $profileInfo['GooglePlus'];
if ($facebook_link_http === false) {
   $faceBookLink = 'https://'.$profileInfo['Facebook'];
} 
if ($linkedin_link_http === false) {
   $linkedinLink = 'https://'.$profileInfo['LinkedIn'];
}
if ($twitter_link_http === false) {
   $twitterLink = 'https://'.$profileInfo['Twitter'];
}
if ($google_plus_link_http === false) {
   $googlePlusLink = 'https://'.$profileInfo['GooglePlus'];
}
?>
<div class="col-md-100  FBIcons">
		 <div class="col-md-15">
		<a href="<?php echo $faceBookLink;?>" target="_blank"> </a>
		</div>
		 <div class="col-md-80">
		<input type="text" value="<?php echo $profileInfo['Facebook'];?>" class="form-control" maxlength="100" id="Facebook" name="Facebook">
		</div>
	  </div>
	  <div class="col-md-100  TwitterIcons">
		 <div class="col-md-15">
		<a href="<?php echo $linkedinLink;?>" target="_blank"> </a>
		</div>
		 <div class="col-md-80">
		<input type="text" value="<?php echo $profileInfo['Twitter'];?>" class="form-control" maxlength="100" id="Twitter" name="Twitter">
		</div>
	  </div>
	  <div class="col-md-100  GooglePlusIcon">
		 <div class="col-md-15 ">
		<a href="<?php echo $googlePlusLink;?>" target="_blank"> </a>
		</div>
		 <div class="col-md-80">
		<input type="text" value="<?php echo $profileInfo['GooglePlus'];?>" class="form-control" maxlength="100" id="GooglePlus" name="GooglePlus">
		</div>
	  </div>
	  <div class="col-md-100  LinkedInIcon">
		 <div class="col-md-15 ">
		<a href="<?php echo $linkedinLink;?>" target="_blank"> </a>
		</div>
		 <div class="col-md-80">
		<input type="text" value="<?php echo $profileInfo['LinkedIn'];?>" class="form-control" maxlength="100" id="LinkedIn" name="LinkedIn">
		</div>
	  </div>