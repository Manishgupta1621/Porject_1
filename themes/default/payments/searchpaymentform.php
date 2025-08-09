<div class='text-center'>

  <div class="col-md-100 col-md-offset-0 col-sm-100">

    <div class="panel panel-default brdr_none_pnnel">

      <div id="SearchFormArea" class="panel-body"> <a href="javascript:void(0)"  class="SearchCancel search_close"><span class="glyphicon glyphicon-remove-circle pull-right custm-close"></span></a>

        <div class="advance_forms">

          <h3 class="thin text-center">Filter By:</h3>

          <form name="JobsSearchForm" id="JobsSearchForm" action="" method="get">

             <div class="col-md-50 col-xs-100 col-sm-50">

            <div class="top-margin clearfix">

              <div class="slider_content_row_2">

                <label class="col-md-100"style="font-size: 13px;">Name:</label>

                <div class=" col-md-100">

                  <div class="slider_txtfield">

                    <input type="text" class="form-control job_name" name="name" id="name"  value="<?php echo $this->input->get('name');?>">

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

                        <input type="text" id="start_date" name="start_date" class="form-control" value="<?php echo $this->input->get('start_date');?>" >

                      </div>

                    </div>

                  </div>

                </div>

                <div class="col-xs-49 col-xs-offset-2 small_row_release">

                  <div class="slider_content_row_2">

                    <label class="col-md-100">End:</label>

                    <div class="col-md-100">

                      <div class="slider_txtfield">

                        <input type="text" name="end_date" id="end_date" class="form-control" value="<?php echo $this->input->get('end_date');?>">

                      </div>

                    </div>

                  </div>

                </div>

              </div>

            </div>

          </div>

          <div class="col-md-50 col-xs-100 col-sm-50">

            <div class="top-margin clearfix">

              <div class="col-md-100 small_row_release">

                <div class="row">

                  <div class="col-xs-49 small_row_release">

                    <div class="slider_content_row_2">

                      <div class="row">

                        <label class="col-md-100">Job#:</label>

                        <div class=" col-md-100">

                          <div class="slider_txtfield">

                            <input type="text"  id="job_no" name="job_no" class="form-control" value="<?php echo $this->input->get('job_no');?>">

                          </div>

                        </div>

                      </div>

                    </div>

                  </div>

                  <div class="col-xs-49 col-xs-offset-2 small_row_release">

                    <div class="slider_content_row_2">

                      <div class="row">

                        <label class="col-md-100">Check#</label>

                        <div class=" col-md-100">

                          <div class="slider_txtfield">

                            <input type="text"  id="check_no" name="check_no" class="form-control"  value="<?php echo $this->input->get('check_no');?>">

                          </div>

                        </div>

                      </div>

                    </div>

                  </div>

                </div>

              </div>

            </div>

            <div class="top-margin clearfix small_row_release">

              <label class="col-md-100 full_label"><strong>Payment Amount:</strong></label>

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

                    <label class="col-md-100">Max:</label>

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

          <div class="clear"></div>

          <div class="col-md-100 top-margin">

            <div class="slider_content_row_2">

              <label class="col-md-100">Direction:</label>

              <div class=" col-md-100">

                <div class="slider_txtfield">

                  <select name="direction" class="form-control">

                    <option value=""></option>

                    <?php

				$DirectionType = $this->config->item('DirectionType');

				foreach($DirectionType as $key=>$value) { 

					$selectedDirection = '';

					if(isset($_GET['direction']) && $_GET['direction']!="" && $_GET['direction']==$key) {

						$selectedDirection = 'selected="selected"';					}

					echo '<option value="'.$key.'" '.$selectedDirection.'>'.$value.'</option>';

				}

				?>

                  </select>

                </div>

              </div>

            </div>

          </div>

          <div class="col-md-50 col-sm-50 col-xs-100">

            <div class="top-margin clearfix">

              <div class="slider_content_row_2">

                <label class="col-md-100">Type:</label>

                <div class="col-md-100">

                  <div class="slider_txtfield">

                    <select class="form-control" name="type">

                      <option value=""></option>

                      <?php

	foreach($CompanyRole as $companyRole) {

		$selectedPeopleType = '';

		if(isset($_GET['type']) && $_GET['type']!="" && $_GET['type']==$companyRole['ID']) {

		$selectedPeopleType = 'selected="selected"';

		}

		echo '<option value="'.$companyRole['ID'].'" '.$selectedPeopleType.'>'.$companyRole['Name'].'</option>';

		}

		$selectedVendor = '';

		$selectedMiscellaneous = '';                                                                if(isset($_GET['type']) && $_GET['type']!="" && $_GET['type']==ROLE_VENDOR) {

		$selectedVendor = 'selected="selected"';                   

		}

		if(isset($_GET['type']) && $_GET['type']!="" && $_GET['type']==ROLE_MISCELLANEOUS) {               

		$selectedMiscellaneous = 'selected="selected"';

		}							

		

?>

                      <option value="<?php echo ROLE_VENDOR;?>" <?php echo $selectedVendor;?>>Vendor</option>

                      <option value="<?php echo ROLE_MISCELLANEOUS;?>" <?php echo $selectedMiscellaneous;?>>Miscellaneous </option>

                    </select>

                  </div>

                </div>

              </div>

            </div>

          </div>

          <div class="col-md-50 col-sm-50 col-xs-100">

            <div class="top-margin clearfix">

              <div class="slider_content_row_2">

                <label class="col-md-100">Recipient:</label>

                <div class="col-md-100">

                  <div class="slider_txtfield">

                    <input id="notes" class="form-control reciepent" type="text" name="recipent_name" value="<?php echo $this->input->get('recipent_name');?>">

                  </div>

                </div>

              </div>

            </div>

          </div>

          <div class="clear"></div>

            <div class="col-lg-100 text-center top-margin">

              <input type="submit" name="submit1" value="Search" class="btn btn-action greenbtn smallbtn">
<input type="hidden" name="AccountID" value="<?php echo $_GET["AccountID"];?>" >
<input type="hidden" name="entityid" value="<?php echo $_GET["entityid"];?>" >
<input type="hidden" name="entity" value="<?php echo $_GET["entity"];?>" >
              <input type="button" name="SearchFormHide" id="SearchFormHide" value="Cancel" class="btn btn-action redbtn smallbtn">

            </div>

          </form>

        </div>

      </div>

    </div>

  </div>

</div>

