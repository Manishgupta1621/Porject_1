<div class='container text-center'>
  <div class="col-md-100 col-md-offset-0 col-sm-98 col-sm-offset-2">
    <div class="panel panel-default brdr_none_pnnel">
      <div id="SearchFormArea" class="panel-body" > <a href="javascript:void(0)"  class="SearchCancel search_close"> <span class="glyphicon glyphicon-remove-circle pull-right custm-close"></span> </a>
        <div class="SearchFormArea advance_forms">
          <h3 class="thin text-center">Filter By:</h3>
          <form name="SearchForm" id="SearchForm" action="" method="get"  >
           <div class="col-md-50 col-sm-50 col-xs-100">
            <div class="top-margin clearfix">
            <div class="slider_content_row_2">
              <label class="col-md-100"> Name:</label>
              <div class=" col-md-100">
                <div class="slider_txtfield"><input type="text" class="form-control " name="name" id="name" value="<?php echo $this->input->get('name');?>"></div>
              </div>
            </div></div>
            <div class="top-margin clearfix"><div class="slider_content_row_2">
              <label class="col-md-100">City:</label>
              <div class=" col-md-100">
                <div class="slider_txtfield"><input type="text" class="form-control"  name="city" id="city" value="<?php echo $this->input->get('city');?>"></div>
              </div></div>
            </div>
          </div>
          <div class="col-md-50 col-sm-50 col-xs-100">
            <div class="top-margin clearfix"><div class="slider_content_row_2">
              <label class="col-md-100">Address:</label>
              <div class=" col-md-100">
               <div class="slider_txtfield"> <input type="text" class="form-control" name="address" id="address" value="<?php echo $this->input->get('address');?>"></div>
              </div></div>
            </div>
            <div class="top-margin clearfix">
              <div class="col-md-100 small_row_release">
                <div class="row">
                  <div class="col-xs-49 small_row_release">
                   <div class="slider_content_row_2"> <div class="row">
                      <label class="col-md-100">State:</label>
                      <div class=" col-md-100">
                       <div class="slider_txtfield"> <select class="form-control" name="state">
                          <option value=""></option>
                          <?php foreach($States as $state) {
    $selectedState = '';
	if($this->input->get('state') && $this->input->get('state')==$state['state_code']) {	
$selectedState = 'selected="selected"';
	}
	?>
                          <option value="<?php echo $state['state_code'];?>" <?php echo $selectedState;?>><?php echo $state['state_code'];?></option>
                          <?php } ?>
                        </select></div>
                      </div>
                    </div></div>
                  </div>
                  <div class="col-xs-49 col-xs-offset-2 small_row_release">
                   <div class="slider_content_row_2"> <div class="row">
                      <label class="col-md-100">Zip:</label>
                      <div class=" col-md-100">
                        <div class="slider_txtfield"><input type="text" class="form-control" name="zip" id="zip" value="<?php if($this->input->get('zip')) { echo $this->input->get('zip'); } ?>"></div>
                      </div>
                    </div>
                  </div></div>
                </div>
              </div>
            </div>
          </div>
          <div class="clear"></div>
            <div class="col-lg-100 text-center top-margin">
              <input type="submit" name="Search" value="Search" class="btn btn-action greenbtn smallbtn">
              <input type="button" name="SearchFormHide" id="SearchFormHide" value="Cancel" class="btn btn-action redbtn smallbtn">
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
