<?php include('clientJS.php');?>
<script>
function AddJob(){	
	$("#client").val();	
	window.location = '<?php echo site_url('client/addjob');?>'+'?client='+$("#client").val();
	
}
</script>

<div id="add_clientpage" class="heavy_space_small_device">
  <div class="maintopbg vendorbg1">
    <div class="container text-center">
      <div class="page-name-display">
        <h2>Client <strong>Management</strong> <?php echo $title; ?></h2>
      </div>
      <div class="clear invis"></div>
    </div>
  </div>
  <div class="container">
    <div class="col-md-100 col-md-offset-0 col-sm-offset-2 small_row_release">
      <div class="row">
        <div class="col-md-100">
          <div class="panel panel-default login_box">
            <form name="client_job" action="#" method="post" class="top-margin">
              <?php 
					
							if($this->session->userdata('ClientId') && $this->input->get('action')!="addjob"){ ?>
              <input type="hidden" name="client" id="client" value="<?php echo $this->session->userdata('ClientId');?>">
              <?php }else { ?>
              <div class="top-margin clearfix"></div>
              <div class="top-margin clearfix">
                <div class="col-md-100 text-center">
                  <?php if($user_role_id == USER_ROLE_FREE_USER && $totalcount >= FREE_USER_ADD_LIMIT ){ ?>
                  <a id="row_modal_1" href="#" onclick="ShowFreeUserLimitMessage('Client')" class="btn btn-action greenbtn customs" data-id="Add" data-toggle="modal" data-target="#myModal_Add">Add New Client </a>
                  <?php }else{ ?>
                  <a href="<?php echo site_url('client/add');?>" class="btn btn-action greenbtn customs"> Add New Client </a>
                  <?php } ?>
                </div>
              </div>
              <div class="top-margin clearfix">
                <div class="col-md-100">
                  <div class="slider_content_row_2">
                    <div class="slider_txtfield">
                      <select class="form-control" name="client" id="client">
                        <option>Select Existing Client</option>
                        <?php foreach($client as $record) {    $selectedclient = '';   if($this->input->post('client') && $this->input->post('client')==$record['ClientID']) {$selectedclient = 'selected="selected"'; }   ?>
                        <option value="<?php echo $record['ClientID'];?>"<?php echo $selectedclient;?>><?php echo $record['ClientName'];?> </option>
                        <?php } ?>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
              <?php } ?>
              <div class="top-margin clearfix">
                <?php if(check_privileges('add-job')==true){ ?>
                <div class="col-md-100 text-center">
                  <input type="button" name="button" value="Add Job for this Client" class="btn btn-action greenbtn customs" onclick="AddJob()">
                  <input type="button" name="button" value="Cancel" class="btn btn-action redbtn customs"  onclick="window.location.href='<?php echo site_url('jobs'); ?>'">
                </div>
                <?php } ?>
              </div>
            </form>
          </div>
          
          <!--end second col--> 
          
        </div>
      </div>
      </form>
    </div>
  </div>
</div>

<!-- Free User Add Limit -->
<div class="modal fade" id="myModal_Add" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"> </div>
