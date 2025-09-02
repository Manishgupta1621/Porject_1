 <div class='container text-center'> <div class="col-md-100 col-md-offset-0 col-sm-98 col-sm-offset-2">
<div class="panel panel-default brdr_none_pnnel">
					<div id="SearchFormAreaBottom" class="panel-body">
		<div class="SearchFormAreaBottom">
							<h3 class="thin text-center">Filter By: 
									<a href="javascript:void(0)"  class="SearchCancelBottom">
									<span class="glyphicon glyphicon-remove-circle pull-right custm-close"></span>
								</a>
							</h3>
							<form name="SearchFormBottom" id="SearchFormBottom" action="" method="get"  >
								<div class="row">
                                <div class="col-md-50">
                                <div class="top-margin clearfix">
									<label class="col-md-40">Company:</label>
									<div class=" col-md-60"><input type="text" class="form-control companyname" name="name" id="companyname" value="<?php if($this->input->get('name')) { echo $this->input->get('name'); } ?>" ></div>							</div>
                                </div>
                                <div class="col-md-50">
								<div class="top-margin clearfix">
									<label class="col-md-30">Date:</label>
									<div class=" col-md-70"><input type="text" name="search_date"  id="search_date" class="search_calender_date " value="<?php if($this->input->get('search_date')) { echo $this->input->get('search_date'); } ?>" readonly></div>
								</div>
                                </div>
                                </div>
								<hr>
								<div class="row">
									<div class="col-lg-100 text-center">
									<input type="submit" name="submitBottom" class="btn btn-action redbtn smallbtn" value="Search">
										<input type="button" name="SearchFormHideBottom" id="SearchFormHideBottom" value="Cancel" class="btn btn-action blackbtn smallbtn">
									</div>
								</div>
							</form>
							</div>
							</div>
					</div>
				</div> </div> 