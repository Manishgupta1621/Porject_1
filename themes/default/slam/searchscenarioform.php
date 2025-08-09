<div class='container text-center'>
  <div class="col-md-100 col-md-offset-0 col-sm-100">
    <div class="panel panel-default brdr_none_pnnel">
      <div id="SearchFormArea" class="panel-body">
        <div class="advance_forms"> <a href="javascript:void(0)"  class="SearchCancel search_close"> <span class="glyphicon glyphicon-remove-circle custm-close"></span> </a>
          <h3 class="thin text-center">Filter By:</h3>
          <form name="SearchForm" id="SearchForm" action="" method="get">
            <div class="col-md-50 col-sm-50 col-xs-100">
              <div class="top-margin clearfix">
                <div class="slider_content_row_2">
                  <label class="col-md-100">Name:</label>
                  <div class=" col-md-100">
                    <div class="slider_txtfield">
                      <input type="text" class="form-control" name="name" id="name"  value="<?php echo $this->input->get('name');?>">
                    </div>
                  </div>
                </div>
              </div>
              <div class="top-margin clearfix small_row_release">
                <label class="col-md-100 full_label"><strong>Amount:</strong></label>
                <div class="row">
                  <div class="col-xs-49 small_row_release">
                    <div class="slider_content_row_2">
                      <label class="col-md-100">Min:</label>
                      <div class="col-md-100">
                        <div class="slider_txtfield">
                          <input type="text" placeholder="$" class="form-control" name="amount_start" value="<?php echo $this->input->get('amount_start');?>">
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-xs-49 col-xs-offset-2 small_row_release">
                    <div class="slider_content_row_2">
                      <label class="col-md-100">max:</label>
                      <div class="col-md-100">
                        <div class="slider_txtfield">
                          <input type="text" placeholder="$" class="form-control" name="amount_end" value="<?php echo $this->input->get('amount_end');?>">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-50 col-sm-50 col-xs-100">
              <div class="top-margin clearfix">
                <div class="slider_content_row_2">
                  <label class="col-md-100">Job #:</label>
                  <div class=" col-md-100">
                    <div class="slider_txtfield">
                      <input type="text" class="form-control"  name="job_no" id="job_no" value="<?php echo $this->input->get('job_no');?>">
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="clear"></div>
            <div class="col-lg-100 text-center top-margin">
              <input type="submit" name="submit" value="Search" class="btn btn-action greenbtn smallbtn">
              <input type="button" name="SearchFormHide" id="SearchFormHide" value="Cancel" class="btn btn-action redbtn smallbtn">
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
