<div class='text-center'>

  <div class="col-md-100 col-md-offset-0 col-sm-100">

    <div class="panel panel-default brdr_none_pnnel">

      <div id="SearchFormArea" class="panel-body"> <a href="javascript:void(0)"  class="SearchCancel search_close"> <span class="glyphicon glyphicon-remove-circle pull-right custm-close"></span> </a>

        <div class="SearchFormArea advance_forms">

          <h3 class="thin text-center">Filter By:</h3>

          <form name="SearchForm" id="SearchForm" action="" method="get"  >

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

              <input type="submit" name="Search" value="Search" class="btn btn-action greenbtn smallbtn">

              <input type="button" name="SearchFormHide" id="SearchFormHide" value="Cancel" class="btn btn-action redbtn smallbtn">

            </div>

          </form>

        </div>

      </div>

    </div>

  </div>

</div>

