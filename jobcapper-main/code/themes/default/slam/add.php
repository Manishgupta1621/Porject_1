<style>
.hide-div {
	display:none !important;
}
.show-div {
	display:block !important;
}
</style>
<link href="//code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel="stylesheet"/>
<script src="//code.jquery.com/ui/1.10.4/jquery-ui.js"></script>
<script type="text/javascript">
 var BASEURL='<?php echo base_url()?>';
	$(document).ready(function(){
		$( "#job-autocomplete" ).autocomplete({
              source: "<?php echo site_url('slam/getJobs');?>",
              minLength: 1,
			  select: function( event, ui ) {
               $( "#job-autocomplete" ).val( ui.item.label );
			   $( "#JobID" ).val( ui.item.value );
			  
			   $("#slamForm").attr('action',BASEURL+'slam/addSlam/'+ui.item.value+'')
               return false;
            }
         });
	});
</script>
<script>
function AddJob(){
	$('#Estimate').parsley().validate();
	if($('#Estimate').parsley().isValid()){
	
		$("#client").val();
		$.post( BASEURL+'slam/addSlam/'+'?client='+$("#client").val()+'&Estimate='+$("#Estimate").val(), function( data ) {
			window.location = BASEURL+'slam/addSlam/'+data;
		});
	
	}
}



$(document).on('click','#addSlamForJob',function(e){
	e.preventDefault();
	
	$("#slamForm").submit();
});
</script>
<div class="container">
  <ol class="breadcrumb">
    <li><a href="<?php echo base_url() ?>">Home</a></li>
  </ol>
  <div class="row">
    <article class="col-xs-100 maincontent"> 
      <!-- <header class="page-header">
        <h1 class="page-title">Sign in</h1>
      </header>-->
      <div class="col-md-100 col-md-offset-0 col-sm-100 col-sm-offset-0">
        <div class="panel panel-default login_box login_box_slamjob">
          <div class="panel-body">
            <h3 class="thin text-center title">Job Selection</h3>
            <form method="post" action="<?php echo site_url('/slam/addSlam/')?>" id="slamForm" data-parsley-validate="">
              <div class="top-margin clearfix">
                <div class="slider_content_row_2">
                  <label class="col-md-100">Estimated Job Value <span class="text-danger">*</span></label>
                  <div class=" col-md-100" >
                    <div class="slider_txtfield"><input type="text" class="form-control" id="Estimate" name="Estimate" required="" parsley-trigger="focusin focusout"/></div>
                  </div>
                </div>
              </div>
              <div class="thin_border top-margin"></div>
              <div class="top-margin clearfix">
                <div class="slider_content_row_2">
                  <label class="col-md-100">Assign SLAM to Job<span class="text-danger"></span></label>
                  <div class="col-md-100">
                   <div class="slider_txtfield"> <input type="text" class="form-control"  id="job-autocomplete"/>
                    <input type="hidden" class="form-control" id="JobID" name="JobID"/></div>
                  </div>
                </div>
              </div>
              <div class="top-margin clearfix">
                <div class="slider_content_row_2">
                  <div class="col-md-100 text-center">
                    <button class="single_btn greenbtn" type="submit" id="addSlamForJob">Add SLAM for job</button>
                  </div>
                </div>
              </div>
              <center>
                <b>OR</b>
              </center>
              <br />
              <div class="top-margin clearfix">
                <div class="slider_content_row_2">
                  <label class="col-md-100">Assign SLAM to New Job For Client<span class="text-danger"></span></label>
                  <div class="col-md-100">
                   <div class="slider_txtfield"> <select class="form-control" name="client" id="client">
                      <?php foreach($client as $record) {    $selectedclient = '';   if($this->input->post('client') && $this->input->post('client')==$record['ClientID']) {$selectedclient = 'selected="selected"'; }   ?>
                      <option value="<?php echo $record['ClientID'];?>"<?php echo $selectedclient;?>><?php echo $record['ClientName'];?> </option>
                      <?php } ?>
                    </select></div>
                  </div>
                </div>
              </div>
              <div class="top-margin clearfix">
                <div class="col-md-100 text-center">  <div class="slider_content_row_2">
                  <button class="single_btn greenbtn" type="button" onclick="AddJob()">Add job for this client</button></div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </article>
  </div>
</div>
