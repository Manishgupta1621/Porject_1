<div class="col-md-100 col-md-offset-0 col-sm-100 small_full_width_container">
  <div class="panel panel-default brdr_none_pnnel">
    <div id="SearchFormAreaBottom" class="panel-body" > <a href="javascript:void(0)"  class="SearchCancelBottom search_close"> <span class="glyphicon glyphicon-remove-circle pull-right custm-close"></span> </a>
      <div class="SearchFormAreaBottom advance_forms">
        <h3 class="thin text-center">Filter By:</h3>
        <form name="SearchFormBottom" id="SearchFormBottom" action="" method="get"  >
          <div class="col-md-50 col-sm-50 col-xs-100">
            <div class="top-margin clearfix">
              <div class="slider_content_row_2">
                <label class="col-md-100">First Name:</label>
                <div class=" col-md-100">
                  <div class="slider_txtfield">
                    <input type="text" class="form-control first_name" name="first_name" id="first_name" value="<?php echo $this->input->get('first_name');?>">
                  </div>
                </div>
              </div>
            </div>
            <div class="top-margin clearfix">
              <div class="slider_content_row_2">
                <label class="col-md-100">Type:</label>
                <div class=" col-md-100">
                  <div class="slider_txtfield">
                    <select class="form-control"  name="people_type" id="people_type">
                      <option value=""></option>
                      <?php 

foreach($CompanyRole as $companyrole) {
	$selectedPeopleType = '';
	if(isset($_GET['people_type']) && $_GET['people_type']!="" && $_GET['people_type']==$companyrole['ID']) {
		$selectedPeopleType = 'selected="selected"';
	}
	echo '<option value="'.$companyrole['ID'].'" '.$selectedPeopleType.'>'.$companyrole['Label'].'</option>';
}
?>
                    </select>
                  </div>
                </div>
              </div>
            </div>
            <div class="top-margin clearfix">
              <div class="slider_content_row_2">
                <label class="col-md-100">City:</label>
                <div class=" col-md-100">
                  <div class="slider_txtfield">
                    <input type="text" class="form-control"  name="city" id="city" value="<?php echo $this->input->get('city');?>">
                  </div>
                </div>
              </div>
            </div>
            <div class="top-margin clearfix">
              <div class="slider_content_row_2">
                <label class="col-md-100">Social Sec #:</label>
                <div class=" col-md-100">
                  <div class="slider_txtfield">
                    <input type="text" class="form-control"  name="social_sec" id="social_sec"  value="<?php echo $this->input->get('social_sec');?>">
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-50 col-sm-50 col-xs-100">
            <div class="top-margin clearfix">
              <div class="slider_content_row_2">
                <label class="col-md-100">Last Name:</label>
                <div class=" col-md-100">
                  <div class="slider_txtfield">
                    <input type="text" class="form-control last_name"  name="last_name" id="last_name" value="<?php echo $this->input->get('last_name');?>">
                  </div>
                </div>
              </div>
            </div>
            <div class="top-margin clearfix">
              <div class="slider_content_row_2">
                <label class="col-md-100">Address:</label>
                <div class=" col-md-100">
                  <div class="slider_txtfield">
                    <input type="text" class="form-control" name="address" id="address" value="<?php echo $this->input->get('address');?>">
                  </div>
                </div>
              </div>
            </div>
            <div class="top-margin clearfix">
              <div class="col-md-100 small_row_release">
                <div class="row">
                  <div class="col-xs-49 small_row_release">
                    <div class="slider_content_row_2">
                      <div class="row">
                        <label class="col-md-100">State:</label>
                        <div class=" col-md-100">
                          <div class="slider_txtfield">
                            <select class="form-control" name="state">
                              <option value=""></option>
                              <?php foreach($States as $state) {
    $selectedState = '';
	if($this->input->get('state') && $this->input->get('state')==$state['state_code']) {	
$selectedState = 'selected="selected"';
	}
	?>
                              <option value="<?php echo $state['state_code'];?>" <?php echo $selectedState;?>><?php echo $state['state_code'];?></option>
                              <?php } ?>
                            </select>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-xs-49 col-xs-offset-2 small_row_release">
                    <div class="slider_content_row_2">
                      <div class="row">
                        <label class="col-md-100">Zip:</label>
                        <div class=" col-md-100">
                          <div class="slider_txtfield">
                            <input type="text" class="form-control" name="zip" id="zip" value="<?php if($this->input->get('zip')) { echo $this->input->get('zip'); } ?>">
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="top-margin clearfix">
              <div class="slider_content_row_2">
                <label class="col-md-100">Driver Lic's:</label>
                <div class=" col-md-100">
                  <div class="slider_txtfield">
                    <input type="text" class="form-control"  name="driver_lic" id="driver_lic" value="<?php echo $this->input->get('driver_lic');?>">
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xs-100">
            <div class="top-margin clearfix">
              <div class="slider_content_row_2">
                <label class="col-md-100">Notes:</label>
                <div class=" col-md-100">
                  <div class="slider_txtfield">
                    <input type="text" class="form-control" name="notes" id="notes" value="<?php echo $this->input->get('notes');?>">
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="clear"></div>
          <div class="col-lg-100 text-center top-margin">
            <input type="submit" name="SearchBottom" value="Search" class="btn btn-action greenbtn smallbtn">
            <input type="button" name="SearchFormHideBottom" id="SearchFormHideBottom" value="Cancel" class="btn btn-action redbtn smallbtn">
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<script>
function ajaxindicatorstart(text){
	if(jQuery('body').find('#resultLoading').attr('id') != 'resultLoading'){
		jQuery('body').append('<div id="resultLoading" style="display:none"><div><img src="<?php echo SITE_THEME;?>default/assets/img/ajax-loader.gif"><div>'+text+'</div></div><div class="bg"></div></div>');
		}
		jQuery('#resultLoading').css({
			'width':'100%',
			'height':'100%',
			'position':'fixed',
			'z-index':'10000000',
			'top':'0',
			'left':'0',
			'right':'0',
			'bottom':'0',
			'margin':'auto'
		});	

		jQuery('#resultLoading .bg').css({
			'background':'#000000',
			'opacity':'0.7',
			'width':'100%',
			'height':'100%',
			'position':'absolute',
			'top':'0'
		});		

		jQuery('#resultLoading>div:first').css({
			'width': '250px',
			'height':'75px',
			'text-align': 'center',
			'position': 'fixed',
			'top':'0',
			'left':'0',
			'right':'0',
			'bottom':'0',
			'margin':'auto',
			'font-size':'16px',
			'z-index':'10',
			'color':'#ffffff'
		});
	    jQuery('#resultLoading .bg').height('100%');
        jQuery('#resultLoading').fadeIn(300);
	    jQuery('body').css('cursor', 'wait');
	}
	function ajaxindicatorstop(){
	    jQuery('#resultLoading .bg').height('100%');
        jQuery('#resultLoading').fadeOut(300);
	    jQuery('body').css('cursor', 'default');
	}
</script>