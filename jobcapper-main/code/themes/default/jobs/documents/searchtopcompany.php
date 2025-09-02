<div class="col-md-100 col-md-offset-0 col-sm-98 col-sm-offset-2">
   <br>
   <div class="panel panel-default brdr_none_pnnel">
      <div id="SearchFormAreaCompany" class="panel-body">
         <div class="SearchFormAreaCompany">
            <h3 class="thin text-center">Filter By: 
               <a href="javascript:void(0)"  class="SearchCancelCompany">
               <span class="glyphicon glyphicon-remove-circle pull-right custm-close"></span>
               </a>
            </h3>
            <form name="SearchFormCompany" id="SearchFormCompany" action="" method="get"  >
               <div class="row">
                  <div class="col-md-50">
                     <div class="top-margin clearfix">
                        <label class="col-md-40">Document Name:</label>
                        <div class=" col-md-60"><input type="text" class="form-control companyname" name="document_name" id="document_name" value="<?php if($this->input->get('document_name')) { echo $this->input->get('document_name'); } ?>" ></div>
                     </div>
                     <div class="top-margin clearfix">
                        <label class="col-md-40">Company Name:</label>
                        <div class=" col-md-60"><input type="text" class="form-control companyname" name="job_name" id="job_name" value="<?php if($this->input->get('job_name')) { echo $this->input->get('job_name'); } ?>" ></div>
                     </div>
                  </div>
                  <div class="col-md-50">
                     <div class="top-margin clearfix">
                        <label class="col-md-40">Date:</label>
                        <div class=" col-md-60"><input type="text" name="search_date"  id="search_date" class="search_calender_date " value="<?php if($this->input->get('search_date')) { echo $this->input->get('search_date'); } ?>" readonly></div>
                     </div>
                  </div>
               </div>
               <hr>
               <div class="row">
                  <div class="col-lg-100 text-center">
                     <input type="hidden" name="document_type" value="company">
                     <input type="submit" name="submit" class="btn btn-action redbtn smallbtn" value="Search">
                     <input type="button" name="SearchFormHideCompany" id="SearchFormHideCompany" value="Cancel" class="btn btn-action blackbtn smallbtn">
                  </div>
               </div>
            </form>
         </div>
      </div>
   </div>
</div>