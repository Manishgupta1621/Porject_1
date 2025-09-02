<?php //echo $this->input->get('start_date');die;?>



<div class="clear"></div>


  <div class="panel panel-default brdr_none_pnnel">

    <div id="SearchFormAreaBottom" class="panel-body"> <a href="javascript:void(0)" class="SearchCancelBottom search_close"><span class="glyphicon glyphicon-remove-circle pull-right custm-close"></span></a>

      <div class="advance_forms">

        <h3 class="thin text-center">Filter By:</h3>

        <form name="JobsSearchFormBottom" id="JobsSearchFormBottom" action="" method="get">

          <input type="hidden" name="formtype" id="formtype" value="bottom">

          <div class="col-md-50 col-sm-50 col-xs-100">

            <div class="top-margin clearfix"> <div class="slider_content_row_2">

              <label class="col-md-100">Client First Name:</label>

              <div class=" col-md-100">

                <div class="slider_txtfield"><input type="text"  class="form-control client_first_name" name="client_first_name" id="client_first_name" value="<?php echo $this->input->get('client_first_name');?>" ></div>

                <?php /*<input type="hidden" name="client" id="client" class="client" value="<?php echo $this->input->get('client');?>">*/?>

              </div></div>

            </div>

            <div class="top-margin clearfix"> <div class="slider_content_row_2">

              <label class="col-md-100">Client Last Name:</label>

              <div class=" col-md-100"><div class="slider_txtfield">

                <input type="text"  class="form-control client_last_name" name="client_last_name" id="client_last_name" value="<?php echo $this->input->get('client_last_name');?>" ></div>

              </div></div>

            </div>

            <div class="top-margin clearfix"> <div class="slider_content_row_2">

              <label class="col-md-100">Job #:</label>

              <div class=" col-md-100">

               <div class="slider_txtfield"> <input type="text" class="form-control job_no"  name="job_no" id="job_no" value="<?php echo $this->input->get('job_no');?>"></div>

              </div></div>

            </div>

            <div class="top-margin clearfix"> <div class="slider_content_row_2">

              <label class="col-md-100">Name:</label>

              <div class=" col-md-100">

                <div class="slider_txtfield"><input type="text" class="form-control job_name"  name="name" id="job_name"  value="<?php echo $this->input->get('name');?>"></div>

              </div>

            </div></div>

            <div class="top-margin clearfix small_row_release">

              <label class="col-md-100 full_label"><strong>Date:</strong></label>

              <div class="row">

                <div class="col-xs-49 small_row_release">

                 <div class="slider_content_row_2">

                  <label class="col-md-100">Start:</label>

                  <div class="col-md-100">

                   <div class="slider_txtfield"> <input type="text" id="start_date" name="start_date" class="form-control" value="<?php echo $this->input->get('start_date');?>" ></div>

                  </div></div>

                </div>

                <div class="col-xs-49 col-xs-offset-2 small_row_release">

                 <div class="slider_content_row_2">

                  <label class="col-md-100">End:</label>

                  <div class="col-md-100">

                   <div class="slider_txtfield"> <input type="text" name="end_date" id="end_date" class="form-control" value="<?php echo $this->input->get('end_date');?>"></div>

                  </div></div>

                </div>

              </div>

            </div>

            <div class="top-margin clearfix">

             <div class="slider_content_row_2">

              <label class="col-md-100">Address Line:</label>

              <div class=" col-md-100">

                <div class="slider_txtfield"><input type="text" class="form-control"  name="job_address_line" id="job_address_line" value="<?php echo $this->input->get('job_address_line');?>"></div>

              </div>

              </div>

            </div>

            <div class="top-margin clearfix">

              <div class="col-md-100 small_row_release">

                <div class="row">

                  <div class="col-xs-32 small_row_release">

                    <div class="slider_content_row_2"> <div class="row">

                      <label class="col-md-100">State:</label>

                      <div class=" col-md-100">

                     <div class="slider_txtfield">   <select name="job_state"  class="form-control">

                          <option></option>

                          <?php if(isset($States) && is_array($States) && count($States)>0) {

							foreach($States as $state){ 

								$job_state_selected="";

								if($this->input->get('job_state')==$state['state_code']){

									$job_state_selected="selected='selected'";

								}

							?>

                          <option value="<?php echo $state['state_code'];?>" <?php echo $job_state_selected?>><?php echo $state['state_code'];?></option>

                          <?php }

}?>

                        </select></div>

                      </div>

                    </div></div>

                  </div>

                  <div class="col-xs-32 col-xs-offset-2 small_row_release">

                    <div class="slider_content_row_2"> <div class="row">

                      <label class="col-md-100">City:</label>

                      <div class=" col-md-100">

                       <div class="slider_txtfield"> <input type="text" class="form-control"  name="job_city" id="job_city" value="<?php echo $this->input->get('job_city');?>"></div>

                      </div>

                    </div></div>

                  </div>

                  <div class="col-xs-32 col-xs-offset-2 small_row_release">

                   <div class="slider_content_row_2">  <div class="row">

                      <label class="col-md-100">Zip:</label>

                      <div class=" col-md-100">

                        <div class="slider_txtfield"><input type="text" class="form-control"  name="job_zip" id="job_zip" value="<?php echo $this->input->get('job_zip');?>"></div>

                      </div>

                    </div></div>

                  </div>

                </div>

              </div>

            </div>

            <div class="top-margin clearfix">

              <div class="clearfix"> <div class="slider_content_row_2">

                <label class="col-md-100">Notes:</label>

                <div class=" col-md-100">

                 <div class="slider_txtfield"> <input type="text" class="form-control" name="notes" id="notes" value="<?php echo $this->input->get('notes');?>"></div>

                </div></div>

              </div>

            </div>

          </div>

          <div class="col-md-50 col-sm-50 col-xs-100">

            <div class="top-margin clearfix small_row_release">

            

              <label class="col-md-100 full_label"><strong>Payment Amount:</strong></label>

              <div class="row">

                <div class="col-xs-49 small_row_release">

                <div class="slider_content_row_2">

                  <label class="col-md-100">Min:</label>

                  <div class="col-md-100">

                   <div class="slider_txtfield"> <input type="text" placeholder="$" class="form-control" name="amount_start" value="<?php echo $this->input->get('amount_start');?>"></div>

                  </div>

                  </div>

                </div>

                <div class="col-xs-49 col-xs-offset-2 small_row_release">

                <div class="slider_content_row_2">

                  <label class="col-md-100">max:</label>

                  <div class="col-md-100">

                    <div class="slider_txtfield"><input type="text" placeholder="$" class="form-control" name="amount_end" value="<?php echo $this->input->get('amount_end');?>"></div></div>

                  </div>

                </div>

              </div>

            </div>

            <div class="top-margin clearfix">

              <div class="col-md-100 small_row_release">

                <div class="row">

                  <div class="col-xs-76 small_row_release">

                    <div class="slider_content_row_2"><div class="row">

                      <label class="col-md-100">Sales Person :</label>

                      <div class=" col-md-100">

                      <div class="slider_txtfield">  <select class="form-control " name="sales_person[]" id="sales_person_search_bottom">

                          <option value="">Select Sales Person</option>

                          <?php foreach($Salesperson as $record) {

$selectedSalesRep='' ;

$ClassSalesRep = '';

foreach($this->input->get('sales_person') as $post_sale_rep) {

if($post_sale_rep == $record['PersonID'] ) {

$selectedSalesRep='selected="selected"';	

$ClassSalesRep='selected';															

}

}

?>

                          <option value="<?php echo $record['PersonID'];?>" <?php echo $selectedSalesRep;?> class="<?php echo $ClassSalesRep;?>"><?php echo $record['SalePersonName'];?></option>

                          <?php } ?>

                        </select></div>

                      </div>

                    </div></div>

                  </div>

                  <div class="col-xs-22 col-xs-offset-2 small_row_release">

                    <div class="row">

                      <label class="col-md-100 full_label">&nbsp;</label>

                      <div class=" col-md-100"> <a id="row_modal_1" href="#" class="btn blackbtn" data-id="browse_Salesperson" data-toggle="modal" data-target="#myModal_browse_salesman">Browse</a> </div>

                    </div>

                  </div>

                </div>

              </div>

            </div>

            <div class="top-margin clearfix">

              <div class="col-md-100 small_row_release">

                <div class="row">

                  <div class="col-xs-76 small_row_release">

                   <div class="slider_content_row_2"> <div class="row">

                      <label class="col-md-100">Manager:</label>

                      <div class=" col-md-100">

                       <div class="slider_txtfield"> <select class="form-control" name="manager[]" id="manager_search_bottom">

                          <option value="">Select Manager</option>

                          <?php foreach($manager as $record) {

$selectedManager='' ;

$ClassManager = '';

foreach($this->input->get('manager') as $post_manager) {

if($post_manager == $record['PersonID'] ) {

$selectedManager='selected="selected"';	

$ClassManager='selected';															

}

}

?>

                          <option value="<?php echo $record['PersonID'];?>" <?php echo $selectedManager;?> class="<?php echo $ClassManager;?>"><?php echo $record['ManagerName'];?></option>

                          <?php } ?>

                        </select></div>

                      </div>

                    </div></div>

                  </div>

                  <div class="col-xs-22 col-xs-offset-2 small_row_release">

                    <div class="row">

                      <label class="col-md-100 full_label">&nbsp;</label>

                      <div class=" col-md-100"> <a id="row_modal_1" href="#" class="btn blackbtn" data-id="browse_Manager" data-toggle="modal" data-target="#myModal_browse_Manager">Browse</a> </div>

                    </div>

                  </div>

                </div>

              </div>

            </div>

            <div class="top-margin clearfix">

              <div class="col-md-100 small_row_release">

                <div class="row">

                  <div class="col-xs-76 small_row_release">

                    <div class="slider_content_row_2"><div class="row">

                      <label class="col-md-100">Adjustor:</label>

                      <div class=" col-md-100">

                      <div class="slider_txtfield">  <select class="form-control" name="adjustor[]" id="insurance_adjustor_search_bottom">

                          <option value="">Select Adjustor</option>

                          <?php foreach($InsuranceAdjustor as $record) {

$selectedAdjustor='' ;

$ClassAdjustor = '';

foreach($this->input->get('adjustor') as $post_adjustor) {

if($post_adjustor == $record['insuranceadjusterID'] ) {

$selectedAdjustor='selected="selected"';	

$ClassAdjustor='selected';															

}

}



?>

                          <option value="<?php echo $record['insuranceadjusterID'];?>" <?php echo $selectedAdjustor;?> class="<?php echo $ClassAdjustor;?>"><?php echo $record['Name'];?></option>

                          <?php } ?>

                        </select></div>

                      </div>

                    </div></div>

                  </div>

                  <div class="col-xs-22 col-xs-offset-2 small_row_release">

                    <div class="row">

                      <label class="col-md-100 full_label">&nbsp;</label>

                      <div class=" col-md-100"> <a id="row_modal_1" href="#" class="btn blackbtn" data-id="browse_InsuranceAd" data-toggle="modal" data-target="#myModal_browse_InsuranceAdjustor">Browse</a> </div>

                    </div>

                  </div>

                </div>

              </div>

            </div>

            <div class="top-margin clearfix"><div class="slider_content_row_2">

              <label class="col-md-100">Ins Company #:</label>

              <div class=" col-md-100">

              <div class="slider_txtfield">  <input type="text" class="form-control"  name="ins_company" id="ins_company" value="<?php echo $this->input->get('ins_company');?>"></div>

              </div>

            </div></div>

            <div class="top-margin clearfix">

            <div class="slider_content_row_2">

              <label class="col-md-100">Job Status:</label>

              <div class=" col-md-100">

               <div class="slider_txtfield"> <select class="form-control" name="job_status_advance" id="job_status_advance" onchange="this.form.submit()">

                  <option value="Filter Job Status"></option>

                  <?php      foreach($JobStatus as $status) { 



$selectedJobStatus = '';  

if($this->input->get('job_status_advance') == $status['JobStatusID'] ) {



$selectedJobStatus = 'selected="selected"';  

}   ?>

                  <option value="<?php echo $status['JobStatusID'];?>" <?php echo $selectedJobStatus;?>><?php echo $status['JobStatusName'];?> </option>

                  <?php } ?>

                </select></div></div>

              </div>

            </div>

            <div class="top-margin clearfix">

              <label class="col-md-100">Quick Search: &nbsp;

                <input type="checkbox" name="quick_search_job" id="quick_search_job" <?php if($this->input->get('quick_search_job') && $this->input->get('quick_search_job')=='on') { echo 'checked="checked"';} ?> >

              </label>

              <div class=" col-md-100"> </div>

            </div>

            <div class="top-margin clearfix">

              <div class="slider_content_row_2">

                <label class="col-md-100">Claim:</label>

                <div class=" col-md-100">

                  <div class="slider_txtfield"><input type="text" class="form-control" name="claim" id="claim" value="<?php echo $this->input->get('claim');?>">

                </div>

              </div>

            </div>

          </div>

          <div class="clear"></div>

          <div class="col-lg-100 text-center top-margin">

            <input type="hidden" name="pagelimit" value="<?php echo $pagelimit; ?>">

            <input type="submit" name="submit" value="Search" class="btn btn-action greenbtn smallbtn">

            <input type="button" name="SearchFormHideBottom" id="SearchFormHideBottom" value="Cancel" class="btn btn-action redbtn smallbtn">

          </div>

        </form>

      </div>

    </div>

  </div>

