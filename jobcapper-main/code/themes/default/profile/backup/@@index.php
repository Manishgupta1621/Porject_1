<script>
function deleteItem() {
if (confirm("Are you sure you want to delete this business card?")) {
return true;
}
return false;
}	
</script>
<div class="maintopbg clientsbg1">
<div class="zspacer mobile">
</div>
<div class="ztitlesep bgblue col-md-31">
<h2>Profile Management</h2>
</div>
<div class="clear invis">
</div>
</div>
<div class="container text-center">
<div id='tabs'>
<ul class="nav nav-tabs ProfileNavTabs">
<li class="active"  ><a href="#profile_step1" data-toggle="tab">Profile</a></li>
<li><a href="#profile_step3" data-toggle="tab">additional information</a></li> 
<li><a href="#profile_step2" data-toggle="tab">change password</a></li> 
</ul></div>	
</div>	
<div class="tab-content">
<div class="tab-pane  active " id="profile_step1">
<?php include 'profile_step_one.php';?>
</div>

<div class="tab-pane" id="profile_step3">
<?php include 'profile_step_three.php';?>
</div>
</div>
