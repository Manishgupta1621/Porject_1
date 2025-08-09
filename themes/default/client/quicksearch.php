

<div class="col-sm-8 text-left">

  <?php if($this->input->get('showallclient')=='on') { ?>

  <!--All Jobs Button-->

  <form name="show_all_client_form" id="search" method="post" action="client-management">

    <input type="submit" name="show_all_client" id="show_all_client"  value='Account Clients' class='redbtn nomar btn btn-action' >

  </form>

  <?php } else { ?>

  <form name="show_all_client_form" id="search" method="post" action="client-management?showallclient=on">

    <input type="submit" name="show_all_client" id="show_all_client"  value='All Clients' class='redbtn nomar btn btn-action' >

  </form>

  <?php } ?>

</div>

<div class="col-sm-74">

  <form name="search" id="search" method="get" action="">

    <div class="clearfix col-md-30 col-sm-70 col-xs-70">

     <div class="slider_content_row_2">

              <div class="slider_txtfield">

      <input type="text"  class="form-control client_name" name="clientname" id="clientname" value="<?php echo $this->input->get('clientname');?>" placeholder ="Search Client" >

      <input type="hidden" name="client" id="client" class="client" value="<?php echo $this->input->get('client');?>"></div></div>

    </div>

    <div class=" col-md-30 col-sm-30 col-xs-30">

      <input type="submit" class="btn redbtn btn-action" value="Search" >

    </div>

  </form>

</div>

<div class="col-sm-10"> <?php echo paginationDropdown();?> </div>
<div class="col-sm-8">
  <?php 

       if(check_privileges('Add-Client')==true){

      if($user_role_id == USER_ROLE_FREE_USER && $totalcount >= FREE_USER_ADD_LIMIT ){ ?>

          <a id="row_modal_1" href="#" onclick="ShowFreeUserLimitMessage('Client')" class="btn btn-action greenbtn" data-id="Add" data-toggle="modal" data-target="#myModal_Add">Add Client</a>

          <?php }else{ ?>

          <a href="<?php echo site_url('add-client');?>" class="btn btn-action greenbtn">Add Client</a>

          <?php } } ?>
</div>

<div class="clear"></div>