<div id="add_venderpage">
  <div class="container"> 
    <div class="col-md-100">
      <hr>
      <form name="editPeople" id="editCategory" method="post" action="<?php echo site_url('edit-invoice-category/'.$data['ID']) ?>">
        <div class="row">
          <h3 class="title"> <?php echo $title; ?></h3>
          <div class="form-container"> 
            <div class="col-md-100">
              <input type="hidden" name="ID" value="<?php echo $CategoryDetail[0]['ID'] ?>">
              <div class="form-group col-md-100">
                <div class="slider_content_row_2">
                  <label class="control-label">Name: <span class="required">*</span></label>
                  <div class="slider_txtfield">
                    <input type="text" name="Name" id="Name" maxlength = "100" class="form-control" value="<?php echo $data['Name'] ?>">
                  </div>
                  <?php echo form_error('Name','<p class="error">','</p>');?>
                </div>
              </div>
            </div>
          </div>
          <hr>
          <div class="clearfix rowsep">&nbsp;</div>
          <div class="row">
            <div class="col-lg-100 text-center">
              <button class="btn smallbtn btn-action greenbtn" type="submit" onclick="return checkvalid();">Save</button>
              <button class="btn smallbtn btn-action redbtn" type="button" onclick="window.location.href='<?php echo base_url();?>categories'">Cancel</button>
            </div>
          </div>
      </form>
    </div>
  </div>
</div>
</div>
<div class="container text-center"> </div>
</div>
<input type="hidden" name="person_role_delete" id="person_role_delete">