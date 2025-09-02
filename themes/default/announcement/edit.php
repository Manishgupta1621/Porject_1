<?php //pr($_POST);?>

<div id="add_venderpage" class="heavy_space_small_device">
  <div class="container"> 
    <!--<div class="maintopbg clientsbg1">	
<div class="container">
<div class="ztitlesep bggreen col-md-28">  <h2>Announcement Management - <?php echo $title; ?></h2>
 
</div>
<div class="clear invis"></div>
</div>
</div>-->
    <div class="table-responsive">
      <div class="small_center_box">
        <h3 class="thin text-center title"><?php echo $title; ?></h3>
        <form name="addvendor" id="addvendor" method="post" action="<?php echo site_url('administration/edit-announcement/'.$AnnouncementID);?>">
          <div class="row">
            <div class="col-md-100">
              <div class="top-margin clearfix"><div class="slider_content_row_2">
                <label class="col-md-100">Announcement Title: <span class="text-danger">*</span></label>
                <div class=" col-md-100">
                  <div class="slider_txtfield"><input type="text" name="title" id="title" maxlength = "100" class="form-control" value="<?php echo $AnnouncementDetail['Title'] ?>"></div>
                  <?php echo form_error('title','<p class="error">','</p>');?></div>
              </div></div>
              <div class="top-margin clearfix"><div class="slider_content_row_2">
                <label class="col-md-100">Announcement Description: <span class="text-danger">*</span></label>
                <div class=" col-md-100">
                 <div class="slider_txtfield"> <textarea class="form-control" name="description" style="min-height:100px;"><?php echo $AnnouncementDetail['Description'];?></textarea></div>
                  <?php echo form_error('description','<p class="error">','</p>');?> </div>
              </div></div>
              <div class="top-margin clearfix"><div class="slider_content_row_2">
                <label class="col-md-100">Location: <span class="text-danger">*</span></label>
                <div class=" col-md-100">
                 <div class="slider_txtfield"> <select class="form-control" name="company">
                    <option value=""></option>
                    <?php foreach($companyList as $list) {
                              $selectedCompany = '';
                              if($AnnouncementDetail['CompanyID'] && $AnnouncementDetail['CompanyID']==$list['ID']) {
                              $selectedCompany = 'selected="selected"';
                              }
							  if($this->input->post('company') && $this->input->post('company')==$list['ID']) {
                              $selectedCompany = 'selected="selected"';
                              }
                              ?>
                    <option value="<?php echo $list['ID'];?>" <?php echo $selectedCompany;?>><?php echo $list['Name'];?></option>
                    <?php } ?>
                  </select></div>
                  <?php echo form_error('company','<p class="error">','</p>');?> </div>
              </div></div>
            </div>
          </div>
          <div class="row" id="commission_div" ></div>
          <hr>

          <div class="row">
            <div class="col-lg-100 text-center">
              <button class="btn btn-action smallbtn greenbtn" type="submit" >Update Announcement</button>
              <button class="btn btn-action smallbtn redbtn" type="button" onclick="window.location.href='<?php echo base_url();?>administration/announcement-management'">Cancel</button>
            </div>
          </div>
          
        </form>
      </div>
    </div>
    <div class="container text-center"> </div>
  </div>
</div>
