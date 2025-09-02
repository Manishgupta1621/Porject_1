<div class='container text-center'>
  <div class="col-md-100 col-md-offset-0 col-sm-100">
    <div class="panel panel-default brdr_none_pnnel">
      <div id="SearchFormArea" class="panel-body"> <a href="javascript:void(0)" class="SearchCancel search_close"><span class="glyphicon glyphicon-remove-circle pull-right custm-close"></span></a>
        <div class="advance_forms">
          <h3 class="thin text-center">Filter By: </h3>
          <form name="JobsSearchForm" id="JobsSearchForm" action="" method="get">
            <div class="col-md-50 col-sm-50 col-xs-100">
              <div class="top-margin clearfix">
                <div class="slider_content_row_2">
                  <label class="col-md-100">Client First Name:</label>
                  <div class=" col-md-100">
                    <div class="slider_txtfield">
                      <input type="text"  class="form-control client_first_name" name="client_first_name" id="client_first_name" value="<?php echo $this->input->get('client_first_name');?>" >
                    </div>
                    <?php /*<input type="hidden" name="client" id="client" class="client" value="<?php echo $this->input->get('client');?>">*/?>
                  </div>
                </div>
              </div>
              <div class="top-margin clearfix">
                <div class="slider_content_row_2">
                  <label class="col-md-100">Job #:</label>
                  <div class=" col-md-100">
                    <div class="slider_txtfield">
                      <input type="text" class="form-control job_no"  name="job_no" id="job_no" value="<?php echo $this->input->get('job_no');?>">
                    </div>
                  </div>
                </div>
              </div>
              <div class="top-margin clearfix small_row_release">
                <label class="col-md-100 full_label"><strong>Date:</strong></label>
                <div class="row">
                  <div class="col-xs-49 small_row_release">
                    <div class="slider_content_row_2">
                      <label class="col-md-100">Start:</label>
                      <div class="col-md-100">
                        <div class="slider_txtfield">
                          <input type="text" class="form-control" name="start_date" id="start_date"  value="<?php echo $this->input->get('start_date');?>">
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-xs-49 col-xs-offset-2 small_row_release">
                    <div class="slider_content_row_2">
                      <label class="col-md-100">End:</label>
                      <div class="col-md-100">
                        <div class="slider_txtfield">
                          <input type="text" class="form-control" name="end_date" id="end_date" value="<?php echo $this->input->get('end_date');?>">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="top-margin clearfix">
                <div class="slider_content_row_2">
                  <label class="col-md-100">Sales Person :</label>
                  <div class=" col-md-100">
                    <div class="slider_txtfield">
                      <select class="form-control" name="sales_person">
                        <option value=""></option>
                        <?php foreach($Salesperson as $record) {




$selectedperson = '';




if($this->input->get('sales_person') && $this->input->get('sales_person')==$record['PersonID']) {




$selectedperson = 'selected="selected"';




}




?>
                        <option value="<?php echo $record['PersonID'];?>" <?php echo $selectedperson;?>><?php echo $record['SalePersonName'];?></option>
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
                  <label class="col-md-100">Client Last Name:</label>
                  <div class=" col-md-100">
                    <div class="slider_txtfield">
                      <input type="text"  class="form-control client_last_name" name="client_last_name" id="client_last_name" value="<?php echo $this->input->get('client_last_name');?>" >
                    </div>
                  </div>
                </div>
              </div>
              <div class="top-margin clearfix small_row_release">
                <label class="col-md-100 full_label"><strong>Contract Amount:</strong></label>
                <div class="row">
                  <div class="col-xs-49 small_row_release">
                    <div class="slider_content_row_2">
                      <label class="col-md-100">Min:</label>
                      <div class="col-md-100">
                        <div class="slider_txtfield">
                          <input type="text" placeholder="$" class="form-control curMask" name="amount_start" value="<?php echo $this->input->get('amount_start');?>">
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-xs-49 col-xs-offset-2 small_row_release">
                    <div class="slider_content_row_2">
                      <label class="col-md-100">max:</label>
                      <div class="col-md-100">
                        <div class="slider_txtfield">
                          <input type="text" placeholder="$" class="form-control curMask" name="amount_end" value="<?php echo $this->input->get('amount_end');?>">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="top-margin clearfix">
                <div class="slider_content_row_2">
                  <label class="col-md-100">Manager:</label>
                  <div class=" col-md-100">
                    <div class="slider_txtfield">
                      <select class="form-control" name="manager">
                        <option value=""></option>
                        <?php foreach($manager as $record) {




$selectedmanager = '';




if($this->input->get('manager') && $this->input->get('manager')==$record['PersonID']) {




$selectedmanager = 'selected="selected"';




}




?>
                        <option value="<?php echo $record['PersonID'];?>" <?php echo $selectedmanager;?>><?php echo $record['ManagerName'];?></option>
                        <?php } ?>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
              <div class="top-margin clearfix">
                <div class="slider_content_row_2">
                  <label class="col-md-100">Job Status:</label>
                  <div class=" col-md-100">
                    <div class="slider_txtfield">
                      <select class="form-control" name="job_status_advance" id="job_status_advance" onchange="this.form.submit()">
                        <option value="Filter Job Status"></option>
                        <?php      foreach($JobStatus as $status) { 

$selectedJobStatus = '';  
if($this->input->get('job_status_advance') == $status['JobStatusID'] ) {

$selectedJobStatus = 'selected="selected"';  
}   ?>
                        <option value="<?php echo $status['JobStatusID'];?>" <?php echo $selectedJobStatus;?>><?php echo $status['JobStatusName'];?> </option>
                        <?php } ?>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="clear"></div>
            <div class="col-lg-100 text-center top-margin">
              <input type="hidden" name="pagelimit" value="<?php echo $pagelimit; ?>">
              <input type="submit" name="submit" value="Search" class="btn btn-action greenbtn smallbtn">
              <input type="button" name="SearchFormHide" id="SearchFormHide" value="Cancel" class="btn btn-action redbtn smallbtn">
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
