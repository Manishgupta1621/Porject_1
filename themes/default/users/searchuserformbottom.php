<div class='container text-center small_full_width_container'>
  <div class="col-md-100 col-md-offset-0 col-sm-100">
    <div class="panel panel-default brdr_none_pnnel">
      <div id="SearchFormAreaBottom" class="panel-body"> <a href="javascript:void(0)"  class="SearchCancelBottom search_close"> <span class="glyphicon glyphicon-remove-circle pull-right custm-close"></span> </a>
        <div class="SearchFormAreaBottom advance_forms">
          <h3 class="thin text-center">Filter By:</h3>
          <form name="SearchFormBottom" id="SearchFormBottom" action="" method="get"  >
            <div class="col-md-50 col-sm-50 col-xs-100">
              <div class="top-margin clearfix">
                <div class="slider_content_row_2">
                  <label class="col-md-100">Username:</label>
                  <div class=" col-md-100">
                    <div class="slider_txtfield">
                      <input type="text" class="form-control username" name="username" id="username" value="<?php if($this->input->get('username')) { echo $this->input->get('username'); } ?>">
                    </div>
                  </div>
                </div>
              </div>
              <div class="top-margin clearfix">
                <div class="slider_content_row_2">
                  <label class="col-md-100">Type:</label>
                  <div class=" col-md-100">
                    <div class="slider_txtfield">
                      <select class="form-control" name="type">
                        <option value=""></option>
                        <?php foreach($user_role as $role) {



                                    $selectedState = '';



									if($this->input->get('type') && $this->input->get('type')==$role['ID']) {



										$selectedState = 'selected="selected"';



									}



									?>
                        <option value="<?php echo $role['ID'];?>" <?php echo $selectedState;?>><?php echo $role['Name'];?></option>
                        <?php } ?>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-50 col-sm-50 col-xs-100">
              <div class="top-margin clearfix">
                <div class="slider_content_row_2">
                  <label class="col-md-100">Company:</label>
                  <div class=" col-md-100">
                    <div class="slider_txtfield">
                      <input type="text" name="company" class="form-control" value="<?php if($this->input->get('company')) { echo $this->input->get('company'); } ?>">
                    </div>
                  </div>
                </div>
              </div>
              <div class="top-margin clearfix">
                <div class="slider_content_row_2">
                  <label class="col-md-100">Date:</label>
                  <div class=" col-md-100">
                    <div class="slider_txtfield">
                      <input type="text" name="search_date"  id="search_date" class="form-control" value="<?php if($this->input->get('search_date')) { echo $this->input->get('search_date'); } ?>">
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="clear"></div>
            <div class="col-lg-100 text-center top-margin">
              <input type="submit" name="submitBottom" class="btn btn-action greenbtn smallbtn" value="Search">
              <input type="button" name="SearchFormHideBottom" id="SearchFormHideBottom" value="Cancel" class="btn btn-action redbtn smallbtn">
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
