<div id="add_venderpage">
  <div class="container"> 
    <div class="col-md-100">
      <hr>
      <form name="editPeople" id="editCategory" method="post" action="<?php echo site_url('custom-items-edit-item/'.$data['ID']) ?>">
        <div class="row">
          <h3 class="title"> <?php echo $title; ?></h3>
          <div class="form-container"> 
            <div class="col-md-100">
              <input type="hidden" name="ID" value="<?php echo $data['ID'] ?>">
              <div class="form-group col-md-100">
                <div class="slider_content_row_2">
                  <label class="control-label">Code: <span class="required">*</span></label>
                  <div class="slider_txtfield">
                    <input type="text" name="Code" id="Code" maxlength = "100" class="form-control" value="<?php echo set_value('Code',$data['Code']); ?>">
                  </div>
                  <?php echo form_error('Code','<p class="error">','</p>');?>
                </div>
              </div>

              <div class="form-group col-md-100">
                <div class="slider_content_row_2">
                  <label class="control-label">Description: <span class="required">*</span></label>
                  <div class="slider_txtfield">
                    <textarea name="Description" id="Description" class="form-control"><?php echo set_value('Description',trim($data['Description'])); ?>                      
                    </textarea>
                  </div>
                  <?php echo form_error('Description','<p class="error">','</p>');?>
                </div>
              </div>

              <div class="form-group col-md-100">
                <div class="slider_content_row_2">
                  <label class="control-label">Price: <span class="required">*</span></label>
                  <div class="slider_txtfield">
                    <input type="text" name="Price" id="Price" class="form-control" value="<?php echo set_value('Price',$data['Price']) ?>">
                  </div>
                  <?php echo form_error('Price','<p class="error">','</p>');?>
                </div>
              </div>

              <div class="form-group col-md-100">
                <div class="slider_content_row_2">
                  <label class="control-label">Category: <span class="required">*</span></label>
                  <div class="slider_txtfield">
                     <select name="CategoryID" id="CategoryID">
                        <option value="">Choose Category</option>
                        <?php if(!empty($Categories)) {
                            foreach ($Categories as $key => $value) { ?>
                       <option value="<?php echo $value['ID']; ?>" <?php echo ($data['CategoryID'] == $value['ID']) ? "selected='selected'" : ""; ?>><?php echo $value['Name']; ?></option>
                           <?php }
                          } ?>
                     </select>
                  </div>
                  <?php echo form_error('CategoryID','<p class="error">','</p>');?>
                </div>
              </div>

            </div>
          </div>
          <hr>
          <div class="clearfix rowsep">&nbsp;</div>
          <div class="row">
            <div class="col-lg-100 text-center">
              <button class="btn smallbtn btn-action greenbtn" type="submit" onclick="return checkvalid();">Save</button>
              <button class="btn smallbtn btn-action redbtn" type="button" onclick="window.location.href='<?php echo base_url();?>items'">Cancel</button>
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