<div id="add_venderpage">
  <div class="table-responsive">
    <h2 class="thin">User Management - <?php echo $title; ?></h2>
    <div class="col-md-100 col-md-offset-0 col-sm-offset-2">
      <div class="panel panel-default">
        <div class="panel-body">
          <div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div>
          <?php




















                     echo validation_errors('<p class="error">');




















                     echo '<p class="succeess">' .$this->session->flashdata('success_msg').'</p>';




















                ?>
          <form name="form1" method="post" action="<?php echo base_url();?>administration/edit-user/<?php echo $UserDetail[0]['ID'] ?>">
            <div class="row">
              <div class="col-md-100">
                <div class="top-margin clearfix">
                  <label class="col-md-20 col-md-offset-10">User Name: <span class="text-danger">*</span></label>
                  <div class=" col-md-40">
                    <input type="text" name="username" id="username" class="form-control" value="<?php echo $UserDetail[0]['Username'] ?>">
                  </div>
                </div>
                <div class="top-margin clearfix">
                  <label class="col-md-20 col-md-offset-10">Email Address: <span class="text-danger">*</span></label>
                  <div class=" col-md-40">
                    <input type="text" name="useremail" id="useremail" class="form-control" value="<?php echo $UserDetail[0]['UserEmail'] ?>">
                  </div>
                </div>
                <div class="top-margin clearfix">
                  <label class="col-md-20 col-md-offset-10">Location: <span class="text-danger">*</span></label>
                  <div class=" col-md-40">
                    <select class="form-control" name="company">
                      <?php foreach($companyList as $list) {




















										$selectedList = '';




















										if(($this->input->post('company') && $this->input->post('company')==$list['ID']) || $getCompanyUser[0]['CompanyID']==$list['ID']) {




















											$selectedList = 'selected="selected"';




















										}




















										?>
                      <option value="<?php echo $list['ID'];?>" <?php echo $selectedList;?>><?php echo $list['Name'];?></option>
                      <?php } ?>
                    </select>
                  </div>
                </div>
                <div class="top-margin clearfix">
                  <label class="col-md-20 col-md-offset-10">Category Type: <span class="text-danger">*</span></label>
                  <div class=" col-md-40">
                    <select class="form-control" name="category_id">
                      <option value=""></option>
                      <?php foreach($categories as $category) {                                    $selectedCat = '';																		if($this->input->post('category_id') && $this->input->post('category_id')==$category['ID'] || $UserDetail[0]['CategoryID']==$category['ID']) {											$selectedCat = 'selected="selected"';									}									?>
                      <option value="<?php echo $category['ID'];?>" <?php echo $selectedCat;?>><?php echo $category['Name'];?></option>
                      <?php } ?>
                    </select>
                  </div>
                </div>
                <div class="top-margin clearfix">
                  <label class="col-md-20 col-md-offset-10">User Type: <span class="text-danger">*</span></label>
                  <div class=" col-md-40">
                    <select class="form-control" name="user_role_id">
                      <?php foreach($user_role as $role) {




















										$selectedRole = '';




















										if(($this->input->post('user_role_id') && $this->input->post('user_role_id')==$role['ID']) || $UserDetail[0]['UserRoleID']==$role['ID']) {




















											$selectedRole = 'selected="selected"';




















										}




















										?>
                      <option value="<?php echo $role['ID'];?>" <?php echo $selectedRole;?>><?php echo $role['Name'];?></option>
                      <?php } ?>
                    </select>
                  </div>
                </div>
              </div>
              <div class="col-md-100"></div>
            </div>
            <hr>
            <div class="row">
              <div class="col-lg-90 text-center col-sm-offset-3">
                <button class="btn btn-action greenbtn" type="submit"  onclick="return checkvalid();">Save</button>
                <button class="btn btn-action redbtn" type="button" onclick="window.location.href='<?php echo base_url();?>administration/user-management'">Cancel</button>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <button class="btn btn-action blackbtn" type="button" onclick="window.location.href='<?php echo base_url();?>administration/user-management/reset-password/<?php echo $UserDetail[0]['ID'];?>'">Reset Password</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  <div class="container text-center"> </div>
</div>
