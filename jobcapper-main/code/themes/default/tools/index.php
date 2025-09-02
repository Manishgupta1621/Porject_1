<div id="vendorpage">
  <div class="maintopbg jobbg1">
    <div class="container text-center">
      <div class="page-name-display">
        <h2>Admin <strong>Tools</strong></h2>
      </div>
      <div class="clear invis"></div>
    </div>
  </div>
  <div class="container">
    <div class="adminOuter">
      <?php if($this->session->flashdata('message')){ ?>
      <div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div>
      <?php } ?>
      <div class="col-md-100">&nbsp;</div>
    </div>
    <div class="buttonGroup create_card_admin">
      <div class="btnOuterMain"><a class="btnAdmin-1 greenbtn" href="<?php echo site_url("admin-tools/cbc");?>">Create Business Card</a></div>
      <p>Create a business card for whose user who don't have <span>Business Cards</span></p>
    </div>
  </div>
</div>
