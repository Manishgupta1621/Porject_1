<script>
function deleteItem() {
   	if (confirm("Are you sure you want to delete this announcement?")) {
   		return true;
	}
   	return false;
   }
</script>

<div id="vendorpage">
  <div class="maintopbg clientsbg1">
    <div class="container text-center">
      <div class="page-name-display">
        <h2>Announcements<strong>Management</strong></h2>
      </div>
      <?php if(check_privileges('add-announcement')==true) { ?>
         <div class="text-left page-name-btns"><a href="<?php echo site_url('administration/add-announcement');?>" class="btn btn-action greenbtn btn-mngnno">Add Announcement</a></div>
      <?php } ?>
      <div class="clear invis"></div>
    </div>
  </div>
  <div class="container text-center">
    <div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div>
    <div class="col-md-100">
      <div class="text-left zdisplaying col-md-10" ></div>
      <div class="col-md-80 text-right margin-bottom-11 "> </div>
      <div class="col-md-10 text-right margin-bottom-11 "> <?php echo paginationDropdown();?> </div>
    </div>
    <div class="clear invis">&nbsp;</div>
    <div class="top-margin">
      <div class="mobile_only_table mobile_accordian">
        <div class="table_head_parent">
          <div class="table_row txtalighright">
            <div class="table_head">Title</div>
            <div class="table_head">Description</div>
            <div class="table_head">Company Name</div>
            <div class="table_head">Action</div>
          </div>
        </div>
        <div class="table_data_parent">
          <div class="accordion">
            <?php
            if(check_privileges('announcement-list')==true){
              if(isset($AnnouncementRecords) && $AnnouncementRecords!="") { 
                  foreach($AnnouncementRecords as $record){
                  ?>
            <h3><i><?php echo $record['Title'];?></i><span><?php echo $record['CompanyName'];?></span></h3>
            <div class="table_row">
              <div class="table_data" scope="row" ><?php echo $record['Title'];?></div>
              <div class="table_data" scope="row" ><?php echo $record['Description'];?></div>
              <div class="table_data" scope="row" ><?php echo $record['CompanyName'];?></div>
              <div class="table_data">
                <?php  if(check_privileges('edit-announcement')==true){ ?>
                <a href="<?php echo site_url('administration/edit-announcement');?>/<?php echo $record['ID']?>"><i class="fa fa-edit table_ico yellow_ico" title="Edit"></i> </a></a>
                <?php  } if(check_privileges('delete-announcement')==true){ ?>
                <a href="<?php echo site_url('announcements/delete');?>/<?php echo $record['ID']?>" onclick="return deleteItem();"><i class="fa fa-close table_ico red_ico"  title="Delete"></i></a>
                <?php } ?>
                <div class="clear"></div>
              </div>
            </div>
            <?php } }else { ?>
            <h3>No data found</h3>
              <div class="no_data_found table_row">
              <div class="table_data">No Records found in database </div>
            </div>
            <?php } } ?>
          </div>
        </div>
        <div class="mobile_pagination top-margin"><?php echo $paginglinks;?></div>
      </div>
      
      
      <table class="table zredstyle table-bordered table-striped nomar mobiletable desktop_table" id="">
        <thead>
          <tr class="txtalighright">
            <th>Title</th>
            <th>Description</th>
            <th>Company Name</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          if(check_privileges('announcement-list')==true){
            if(isset($AnnouncementRecords) && $AnnouncementRecords!="") { 
                  foreach($AnnouncementRecords as $record){
                  ?>
          <tr>
            <td scope="row" ><?php echo $record['Title'];?></td>
            <td scope="row" ><?php echo $record['Description'];?></td>
            <td scope="row" ><?php echo $record['CompanyName'];?></td>
            <td style="vertical-align: middle;" class="text-muted"><?php  if(check_privileges('edit-announcement')==true){ ?>
              <a href="<?php echo site_url('administration/edit-announcement');?>/<?php echo $record['ID']?>"><i class="fa fa-edit table_ico yellow_ico" title="Edit"></i> </a></a>
              <?php  } if(check_privileges('delete-announcement')==true){ ?>
              <a href="<?php echo site_url('announcements/delete');?>/<?php echo $record['ID']?>" onclick="return deleteItem();"><i class="fa fa-close table_ico red_ico"  title="Delete"></i></a>
              <?php } ?></td>
          </tr>
          <?php } }else { ?>
          <tr class="no_data_found">
            <td class="text-success" colspan="4" align="center" style="text-align:center">No Records found in database </td>
          </tr>
          <?php } } ?>
          <tr class="no_data_found">
            <td class="text-success" colspan="4" align="center" style="text-align:center"><?php echo $paginglinks;?></td>
          </tr>
        </tbody>
      </table>
      <div class="clear"></div>
    </div>
    <div class="fright martop6"> <?php echo "Displaying $paging_result_start - $paging_result_end of $paging_result_total";?> </div>
  </div>
</div>
</div>
