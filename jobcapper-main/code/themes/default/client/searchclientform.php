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

                      <input type="text" class="form-control first_name" name="first_name" id="first_name" value="<?php if($this->input->get('first_name')) { echo $this->input->get('first_name'); } ?>">

                    </div>

                  </div>

                </div>

              </div>

              <div class="top-margin clearfix">

                <div class="slider_content_row_2">

                  <label class="col-md-100">Last Name:</label>

                  <div class=" col-md-100">

                    <div class="slider_txtfield">

                      <input type="text" class="form-control last_name" name="last_name" id="last_name" value="<?php if($this->input->get('last_name')) { echo $this->input->get('last_name'); } ?>">

                    </div>

                  </div>

                </div>

              </div>

              <div class="top-margin clearfix">

                <div class="slider_content_row_2">

                  <label class="col-md-100">Address:</label>

                  <div class=" col-md-100">

                    <div class="slider_txtfield">

                      <input type="text" class="form-control"  name="address" value="<?php if($this->input->get('address')) { echo $this->input->get('address'); } ?>">

                    </div>

                  </div>

                </div>

              </div>

              <div class="top-margin clearfix">

                <div class="slider_content_row_2">

                  <label class="col-md-100">State:<span class="text-danger">*</span></label>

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

            <div class="col-md-50 col-sm-50 col-xs-100">

              <div class="top-margin clearfix">

                <div class="col-md-100 small_row_release">

                  <div class="row">

                    <div class="col-xs-49 small_row_release">

                      <div class="slider_content_row_2">

                        <div class="row">

                          <label class="col-md-100">Area Code:</label>

                          <div class=" col-md-100">

                            <div class="slider_txtfield">

                              <input type="text" class="form-control" name="area_code" value="<?php if($this->input->get('area_code')) { echo $this->input->get('area_code'); } ?>">

                            </div>

                          </div>

                        </div>

                      </div>

                    </div>

                    <div class="col-xs-49 col-xs-offset-2 small_row_release">

                      <div class="slider_content_row_2">

                        <div class="row">

                          <label class="col-md-100">Number:</label>

                          <div class=" col-md-100">

                            <div class="slider_txtfield">

                              <input type="text" class="form-control" name="phone_number" value="<?php if($this->input->get('phone_number')) { echo $this->input->get('phone_number'); } ?>">

                            </div>

                          </div>

                        </div>

                      </div>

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

                          <label class="col-md-100">City:</label>

                          <div class=" col-md-100">

                            <div class="slider_txtfield">

                              <input type="text" class="form-control" name="city" value="<?php if($this->input->get('city')) { echo $this->input->get('city'); } ?>">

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

                              <input type="text" class="form-control" name="zip" value="<?php if($this->input->get(zip)) { echo $this->input->get('zip'); } ?>">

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

                  <label class="col-md-100">Email:<span class="text-danger">*</span></label>

                  <div class=" col-md-100">

                    <div class="slider_txtfield">

                      <input type="text" name="email" class="form-control" value="<?php if($this->input->get('email')) { echo $this->input->get('email'); } ?>">

                    </div>

                  </div>

                </div>

              </div>

            </div>

            <div class="clear"></div>

            <div class="col-md-100">

              <div class="top-margin clearfix">

                <div class="slider_content_row_2">

                  <label class="col-md-100">Notes:</label>

                  <div class=" col-md-100">

                    <div class="slider_txtfield">

                      <input type="text" name="notes" class="form-control" value="<?php if($this->input->get('notes')) { echo $this->input->get('notes'); } ?>">

                    </div>

                  </div>

                </div>

              </div>

            </div>

            <div class="clear"></div>

            <div class="col-lg-100 text-center top-margin">

              <input type="submit" name="submit" class="btn btn-action greenbtn smallbtn" value="Search">

              <input type="button" name="SearchFormHide" id="SearchFormHide" value="Cancel" class="btn btn-action redbtn smallbtn">

            </div>

          </form>

        </div>

      </div>

    </div>

  </div>

</div>

