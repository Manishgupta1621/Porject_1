<?php //pr($user_role);?>

<div class="col-md-100 col-md-offset-0 col-sm-98 col-sm-offset-1">
  <div class="panel panel-default brdr_none_pnnel">
    <div id="SearchFormArea">
      <div class="panel-body redgrbg">
        <h3 class="thin text-center filter_title clearfix"><span class="text-right col-md-25 col-sm-30 col-xs-100">Filter By:</span>
          <div class="col-md-50 col-sm-50 col-xs-80">
          <div class="slider_content_row_2">
          <div class="slider_txtfield">
            <select name="advance_filter_card" id="advance_filter_card" class="form-control">
              <option value="">Select Option</option>
              <option value="firstNameAdvanceFilter">First Name</option>
              <option value="lastNameAdvanceFilter">Last Name</option>
              <option value="tradeAdvanceFilter">Trade</option>
              <option value="roleAdvanceFilter">Role</option>
            </select>
            </div>
            </div>
          </div>
          <div class="col-md-20 col-sm-20 col-xs-20 advanceFilterHide text-left"> <a href="javascript:void(0);" class="btn greenbtn" id="plusAdvanceFilter"><i class="fa fa-plus"></i></a> </div>
          <a href="javascript:void(0)"  class="SearchCancel"> <span class="glyphicon glyphicon-remove-circle pull-right custm-close"></span> </a> </h3>
		  
		  <?php //print_r($profileCategoriesData ) ;?>
        <div id="tradeCategoryOptionHtml" class="advanceFilterHide" style="display:none;">
          <?php foreach($profileCategoriesData as $skill) {
				  $selectedRole = '';
				  if($this->input->get('profile_skill') && $this->input->get('profile_skill')==$skill['ID']) {	
					$selectedRole = 'selected="selected"';
				  }
				  ?>
          <option value="<?php echo $skill['Trade_ID'];?>" <?php echo $selectedRole;?>><?php echo $skill['Label'];?></option>
          <?php } ?>
        </div>
        <div id="MainCategoryOptionHtml" class="advanceFilterHide" style="display:none;">
          <?php foreach($profileCategoryMain as $skill) {
                              $selectedRole = '';
                              if($this->input->get('profile_skill_main') && $this->input->get('profile_skill_main')==$skill['ID']) {	
								$selectedRole = 'selected="selected"';
                              }
                              ?>
          <option value="<?php echo $skill['ID'];?>" <?php echo $selectedRole;?>><?php echo $skill['Label'];?></option>
          <?php } ?>
        </div>
        <form name="SearchForm" id="SearchForm" action="" method="get" class="small_row_release">
          <div class="row" id="advanceFilterAppendArea"> </div>
          <div class="row">
            <div class="col-lg-100 text-center"> &nbsp; </div>
          </div>
          <div class="row advanceFilterHide advanceFilterHideButtons" >
            <div class="col-md-50 col-md-offset-25  col-sm-70 col-sm-offset-15 col-xs-100 col-xs-offset-0 text-center"><div class="slider_content_row_2">
              <input type="submit" name="submit" value="Search" class="double_btn greenbtn">
              <input type="button" name="SearchFormHide" id="SearchFormHide" value="Cancel" class="double_btn redbtn"></div>
            </div>
          </div>
        </form>
      </div>
    </div>
    <div id="myBussinessCard" class="three_cards">
      <div class="businessCard three_cards_block three_cards_block_one" style="display:none;"></div>
      <div class="businessCard three_cards_block three_cards_block_two"style="display:none;"></div>
      <div class="businessCard three_cards_block three_cards_block_three"style="display:none;"></div>
    </div>
  </div>
</div>
<script src="<?php echo SITE_THEME;?>default/cards/js/advanceFilter.js"></script> 
