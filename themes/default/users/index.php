<?php 
   $showSearchForm = 0;
   if(isset($_GET['submit']) && $_GET['submit']!=""){
   	$showSearchForm = true;

   }

   $showSearchFormBottom = 0;

   if(isset($_GET['submitBottom']) && $_GET['submitBottom']!=""){

   	$showSearchFormBottom = true;

   }

   ?>
<!--<script src="<?php //echo SITE_THEME;?>default/assets/js/jquery-1.10.2.js"></script>-->
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.js"></script>
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.css">
<script type="text/javascript">

   $(function() {

   	$("#search_date").datepicker();

   	$( "#search_date" ).datepicker( "option", "dateFormat", "mm/dd/y" );

   });

    $(function(){

   var showSearch = '<?php echo $showSearchForm;?>';

   	if(showSearch==1){

   		$( "#SearchFormArea" ).show();

   		$( ".advance-search" ).hide();

   	}else{

   		$( "#SearchFormArea" ).hide();	

   	}

   	$( "#SearchFormShow, .shprc" ).click(function() {

   		$( "#SearchFormArea" ).slideToggle( "slow" );

   $( ".advance-search" ).slideToggle("slow" );

   	});

   	$( "#SearchFormHide, .shprc,.SearchCancel" ).click(function() {

   		$( "#SearchFormArea" ).slideToggle( "slow" );

   		if(showSearch==0){

   $( ".advance-search" ).slideToggle("slow" );

   		}else{

   $( ".advance-search" ).slideDown();

   		}

   	});

   	

   	//Bottom Search Form 

   	

   	var showSearchBottom = '<?php echo $showSearchFormBottom;?>';

   	if(showSearchBottom==1){

   		$( "#SearchFormAreaBottom" ).show();

   		$( ".advance-search-bottom" ).hide();

   	}else{

   		$( "#SearchFormAreaBottom" ).hide(); 

   	}

   	

   	$( "#SearchFormShowBottom" ).click(function() {

   		$( "#SearchFormAreaBottom" ).slideToggle( "slow" );

   $( ".advance-search-bottom" ).slideToggle("slow" );

    $('html,body').animate({

   	scrollTop: $("#SearchFormBottom").offset().top},

   	'slow');

   	});

   	

   	$( "#SearchFormHideBottom, .shprc,.SearchCancelBottom" ).click(function() {

   		$( "#SearchFormAreaBottom" ).slideToggle( "slow" );	

   		if(showSearchBottom==0){

   $( ".advance-search-bottom" ).slideToggle("slow" );

   		}else{

   $( ".advance-search-bottom" ).slideDown();

   		}

   	});

   	//End Search Bottom Form

   	

   	$('.username').autocomplete({

   		

   		source: function( request, response ) {

   $.ajax({

   url : '<?php echo site_url('users/autocomplete');?>',

   dataType: "json",

   method: 'post',

   data: {

      username: request.term,

      

   },

    success: function( data ) {

   	 response( $.map( data, function( item ) {

   		 

   		return {

   label: item.Username,

   value: item.Username ,

   data : item

   		}

   	}));

   }

   });

   		},

   autoFocus: true,	      	

   minLength: 0,

   select: function( event, ui ) {

   		

   }     	

   	});	

   	

   });

   function deleteItem() {

   	if (confirm("Are you sure you want to delete this user?")) {

   		return true;

   	}

   	return false;

   }
   
   
	function harddeleteItem() {

   	if (confirm("Are you sure you want to hard delete this user?")) {

   		return true;

   	}

   	return false;

   }
   	

</script>

<div id="vendorpage">
  <div class="maintopbg clientsbg1">
    <div class="container text-center">
      <div class="page-name-display">
        <h2>User <strong>Management</strong></h2>
      </div>
      <div class="text-left page-name-btns">
        <input type="button" name="SearchFormShow" id="SearchFormShow" value="Advance Search" class="btn bluebtn btn-action">
        <?php  if(check_privileges('Add-User')==true){ ?>
        <a href="<?php echo site_url('administration/add-user');?>" class="btn btn-action greenbtn">Add</a>
        <?php } ?>
      </div>
    </div>
    <div class="clear invis"></div>
  </div>
  <div class="custom-change-width">
    <div class="add_deletepaging col-md-100 postnRelatve">
      <?php include 'searchuserform.php' ; ?>
    </div>
  </div>
  <div class="container text-center">
    <div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div>
    <div class="col-md-100">
      <div class="text-left zdisplaying col-md-10" ></div>
      <div class="col-md-80 text-right margin-bottom-11 "> </div>
      <div class="col-md-10 text-right margin-bottom-11 "> <?php echo paginationDropdown();?> </div>
      <div class="col-md-100">
        <div class="col-md-15" style="text-align:left"><?php echo $paginglinks;?></div>
        <div class="col-md-70" style="text-align:center">
          <div class="aplhaAbhtsSort">
            <?php 
	foreach (range('A', 'Z') as $char) { 
	$seletedAlphaclass = 'Alpha';
			if($this->input->get('keyword')==$char){
				$seletedAlphaclass ="Alphaactive";
			}
	?>
            <a href="<?php echo site_url('administration/user-management'.$SearchPaging."&keyword=".$char);?>" class="<?php echo $seletedAlphaclass;?>"><?php echo $char;?></a>
            <?php };?>
          </div>
          <div class="clear"></div>
        </div>
        <div class="col-md-15" style="text-align:right"><?php echo "Displaying $paging_result_start - $paging_result_end of $paging_result_total";?></div>
      </div>
    </div>
    <div class="clear invis">&nbsp;</div>
    <div class="top-margin">
      <div class="mobile_only_table mobile_accordian">
        <div class="table_head_parent">
          <div class="table_row txtalighright">
            <div class="table_head"><a class="jc_black_link" href="<?php echo site_url('administration/user-management'.$SearchPaging.'&sortfield=username&sortorder='.$sortOrderUserName);?>" title="Click to Sort By Name" >Email
              <?php if($sortOrderUserName=='asc' &&  $showCursorUserName=='on' ) { ?>
              <i class="fa fa-sort-asc text-right"></i>
              <?php } elseif($sortOrderUserName=='desc' &&  $showCursorUserName=='on' ) {  ?>
              <i class="fa fa-caret-up"></i>
              <?php } else {} ?>
              </a></div>
            <div class="table_head"><a class="jc_black_link" href="<?php echo site_url('administration/user-management'.$SearchPaging.'&sortfield=company&sortorder='.$sortOrderCompany);?>" title="Click to Sort By Nick Name" >Company
              <?php if($sortOrderCompany=='asc' &&  $showCursorCompany=='on' ) { ?>
              <i class="fa fa-sort-asc text-right"></i>
              <?php } elseif($sortOrderCompany=='desc' &&  $showCursorCompany=='on' ) {  ?>
              <i class="fa fa-caret-up"></i>
              <?php } else {} ?>
              </a></div>
            <div class="table_head"><a class="jc_black_link" href="<?php echo site_url('administration/user-management'.$SearchPaging.'&sortfield=type&sortorder='.$sortOrderType);?>" title="Click to Sort By Nick Name" >Type
              <?php if($sortOrderType=='asc' &&  $showCursorType=='on' ) { ?>
              <i class="fa fa-sort-asc text-right"></i>
              <?php } elseif($sortOrderType=='desc' &&  $showCursorType=='on' ) {  ?>
              <i class="fa fa-caret-up"></i>
              <?php } else {} ?>
              </a></div>
            <div class="table_head"><a class="jc_black_link" href="<?php echo site_url('administration/user-management'.$SearchPaging.'&sortfield=date&sortorder='.$sortOrderDate);?>" title="Click to Sort By Address">Date Added
              <?php if($sortOrderDate=='asc' &&  $showCursorDate=='on') { ?>
              <i class="fa fa-sort-asc text-right"></i>
              <?php } elseif($sortOrderDate=='desc' &&  $showCursorDate=='on') {  ?>
              <i class="fa fa-caret-up"></i>
              <?php } ?>
              </a></div>
            <div class="table_head"> Action</div>
          </div>
        </div>
        <div class="table_data_parent">
          <div class="accordion">
            <?php 
             if(check_privileges('users')==true){

                if(isset($userRecords) && $userRecords!="") { 

                  foreach($userRecords as $record){  

                  

                  ?>
            <h3><i><?php echo $record['CompanyName'];?></i><span><?php echo $record['Username'];?></span></h3>
            <div class="table_row">
              <div class="table_data" scope="row" onclick="selectRow('<?php echo $record['ID'] ?>')"><?php echo $record['Username'];?></div>
              <div class="table_data" scope="row" onclick="selectRow('<?php echo $record['ID'] ?>')"><?php echo $record['CompanyName'];?></div>
              <div class="table_data" scope="row" onclick="selectRow('<?php echo $record['ID'] ?>')"><?php echo $record['UserRole'];?></div>
              <div class="table_data" onclick="selectRow('<?php echo $record['ID'] ?>')" ><?php echo mdate($this->config->item('dateFormatString'),strtotime($record['CreatedAt']));?></div>
              <div class="table_data" style="vertical-align: middle;">
                <?php  if(check_privileges('Edit-User')==true){ ?>
                <a href="<?php echo site_url('administration/edit-user');?>/<?php echo $record['ID']?>"><i class="fa fa-edit table_ico yellow_ico" title="Edit"></i> </a></a>
                <?php  } if(check_privileges('Delete-User')==true){ ?>
                <a href="<?php echo site_url('users/delete');?>/<?php echo $record['ID']?>" onclick="return deleteItem();"><i class="fa fa-close table_ico red_ico"  title="Delete"></i></a>
                <?php } ?>
                <div class="clear"></div>
              </div>
            </div>
            <?php } } else { ?>
            <h3>No data found</h3>
            <div class="no_data_found table_row">
              <div class="table_data">No Records found in database </div>
            </div>
            <?php } } ?>
          </div>
        </div>
      </div>
      <table class="table zredstyle table-bordered table-striped nomar mobiletable desktop_table" id="vendorpagetop">
        <thead>
          <tr class="txtalighright">
            <th><a class="jc_black_link" href="<?php echo site_url('administration/user-management'.$SearchPaging.'&sortfield=username&sortorder='.$sortOrderUserName);?>" title="Click to Sort By Name" > Username
              <?php if($sortOrderUserName=='asc' &&  $showCursorUserName=='on' ) { ?>
              <i class="fa fa-sort-asc text-right"></i>
              <?php } elseif($sortOrderUserName=='desc' &&  $showCursorUserName=='on' ) {  ?>
              <i class="fa fa-caret-up"></i>
              <?php } else {} ?>
              </a></th>
            <th><a class="jc_black_link" href="<?php echo site_url('administration/user-management'.$SearchPaging.'&sortfield=company&sortorder='.$sortOrderCompany);?>" title="Click to Sort By Nick Name" >Company
              <?php if($sortOrderCompany=='asc' &&  $showCursorCompany=='on' ) { ?>
              <i class="fa fa-sort-asc text-right"></i>
              <?php } elseif($sortOrderCompany=='desc' &&  $showCursorCompany=='on' ) {  ?>
              <i class="fa fa-caret-up"></i>
              <?php } else {} ?>
              </a></th>
            <th><a class="jc_black_link" href="<?php echo site_url('administration/user-management'.$SearchPaging.'&sortfield=type&sortorder='.$sortOrderType);?>" title="Click to Sort By Nick Name" >Type
              <?php if($sortOrderType=='asc' &&  $showCursorType=='on' ) { ?>
              <i class="fa fa-sort-asc text-right"></i>
              <?php } elseif($sortOrderType=='desc' &&  $showCursorType=='on' ) {  ?>
              <i class="fa fa-caret-up"></i>
              <?php } else {} ?>
              </a></th>
            <th><a class="jc_black_link" href="<?php echo site_url('administration/user-management'.$SearchPaging.'&sortfield=date&sortorder='.$sortOrderDate);?>" title="Click to Sort By Address">Date Added
              <?php if($sortOrderDate=='asc' &&  $showCursorDate=='on') { ?>
              <i class="fa fa-sort-asc text-right"></i>
              <?php } elseif($sortOrderDate=='desc' &&  $showCursorDate=='on') {  ?>
              <i class="fa fa-caret-up"></i>
              <?php } ?>
              </a></th>
            <th class="text-right"> Action</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          if(check_privileges('users')==true){

          if(isset($userRecords) && $userRecords!="") { 

                  foreach($userRecords as $record){  

                  

                  ?>
          <tr>
            <td scope="row" onclick="selectRow('<?php echo $record['ID'] ?>')"><?php echo $record['Username'];?></td>
            <td scope="row" onclick="selectRow('<?php echo $record['ID'] ?>')"><?php echo $record['CompanyName'];?></td>
            <td scope="row" onclick="selectRow('<?php echo $record['ID'] ?>')"><?php echo $record['UserRole'];?></td>
            <td class="text-success" onclick="selectRow('<?php echo $record['ID'] ?>')" ><?php echo mdate($this->config->item('dateFormatString'),strtotime($record['CreatedAt']));?></td>
            <td style="vertical-align: middle;" class="text-muted"><?php  if(check_privileges('Edit-User')==true){ ?>
              <a href="<?php echo site_url('administration/edit-user');?>/<?php echo $record['ID']?>"><i class="fa fa-edit table_ico yellow_ico" title="Edit"></i> </a></a>
              <?php  } if(check_privileges('Delete-User')==true){ ?>
              <a href="<?php echo site_url('users/delete');?>/<?php echo $record['ID']?>" onclick="return deleteItem();"><i class="fa fa-close table_ico red_ico"  title="Delete"></i></a>
              <?php } if($this->session->userdata('UserRoleID')==USER_ROLE_ADMINISTRATOR){ ?>
              <a href="<?php echo site_url('userdelete/index');?>/<?php echo $record['ID']?>" onclick="return harddeleteItem();"><i class="fa fa-close table_ico red_ico"  title="Delete"></i></a>
              <?php }?>
			  
			  
              <div class="clear"></div></td>
          </tr>
          <?php } } else { ?>
          <tr class="no_data_found">
            <td class="text-success" colspan="5" align="center" style="text-align:center">No Records found in database </td>
          </tr>
          <?php } } ?>
        </tbody>
      </table>
      <div class="clear"></div>
    </div>
    <div class="col-md-100">
      <div class="col-md-15" style="text-align:left"><?php echo $paginglinks;?></div>
      <div class="col-md-70" style="text-align:center;">
        <div class="aplhaAbhtsSort">
          <?php 
	foreach (range('A', 'Z') as $char) { 
	$seletedAlphaclass = 'Alpha';
			if($this->input->get('keyword')==$char){
				$seletedAlphaclass ="Alphaactive";
			}
	?>
          <a href="<?php echo site_url('administration/user-management'.$SearchPaging."&keyword=".$char);?>" class="<?php echo $seletedAlphaclass;?>"><?php echo $char;?></a>
          <?php };?>
        </div>
        <div class="clear"></div>
      </div>
      <div class="col-md-15" style="text-align:right"><?php echo "Displaying $paging_result_start - $paging_result_end of $paging_result_total";?></div>
    </div>
    <div class="add_deletepaging martop actionCstm postnRelatve">
      <?php /*<div class="col-md-17">

         <?php 

            if(check_privileges('Edit-User')==true || check_privileges('Delete-User')==true ){ ?> 

         <select id="useraction" name="useraction" class="form-control useraction">

            <option value="">Select Action</option>

            <?php 

               if(check_privileges('Edit-User')==true){ ?> 

            <option value="edit">Edit</option>

            <?php } 

               if(check_privileges('Delete-User')==true){ ?> 

            <option value="delete">Delete</option>

            <?php } ?>

         </select>

         <?php } ?>

      </div>*/ ?>
      <div class="col-md-28 advance-search">
        <input type="button" name="SearchFormShowBottom" id="SearchFormShowBottom" value="Advance Search" class="btn redbtn smallbtn btn-action">
        <?php if(check_privileges('Add-User')==true){ ?>
        <a href="<?php echo site_url('administration/add-user');?>" class="btn greenbtn smallbtn btn-action btn-mngnnoo">Add</a>
        <?php } ?>
      </div>
      <?php include 'searchuserformbottom.php';?>
    </div>
  </div>
</div>
</div>
<script type="text/javascript">

   $('.useraction').on('change', function() {

   var action = this.value ;

   var count = $(".Actioncheckbox:checked").length;

   if(action!='' && count >0 ){

   		if(count > 1){

   alert('You may perform action only one record at a time');

   }else{

   var ActionID = $( ".Actioncheckbox:checked").val();

   if(action=='edit'){

   location.href="<?php echo site_url('administration/edit-user');?>/"+ActionID;

   }else if(action=='delete'){

   if (confirm("Are you sure you want to delete this user?")) {

   location.href="<?php echo site_url('users/delete');?>/"+ActionID;

   }

   return false;

   }else{

   //location.href="<?php echo site_url('add-scenario');?>/"+ActionID;

   }

   }

   }else{

   alert('Please chose any one action and checked one checkbox');

   }

   });

</script>