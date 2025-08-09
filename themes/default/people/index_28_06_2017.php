<?php

$showSearchForm = 0;

if(isset($_GET['Search']) && $_GET['Search']!=""){

	$showSearchForm = true;

}

$showSearchFormBottom = 0;

if(isset($_GET['submitBottom']) && $_GET['submitBottom']!=""){

	$showSearchFormBottom = true;

}

$checked_insurance_adjuster = 'checked="checked"';

$insurance_adjuster_hidden_value = '1';

if(isset($_GET['insurance_adjuster_hidden']) && $_GET['insurance_adjuster_hidden']=='0'){	

	$checked_insurance_adjuster = '';

	$insurance_adjuster_hidden_value = '0';

}

?>

<!--<script src="//ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js" type="text/javascript"></script>-->

<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>

<link rel="stylesheet" type="text/css" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.min.css" >

<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.min.js"></script>

<script type="text/javascript">

function moveScroll(){
    var scroll = $(window).scrollTop();
    var anchor_top = $("#vendorpagetop").offset().top;
    var anchor_bottom = $("#bottom_anchor").offset().top;
    if (scroll>anchor_top && scroll<anchor_bottom) {
    clone_table = $("#clone");
    if(clone_table.length == 0){
        clone_table = $("#vendorpagetop").clone();
        clone_table.attr('id', 'clone');
        clone_table.css({position:'fixed',
                 'pointer-events': 'none',
                 top:0});
        clone_table.width($("#vendorpagetop").width());
        $("#table-container").append(clone_table);
        $("#clone").css({visibility:'hidden'});
        $("#clone thead").css({visibility:'visible'});
    }
    } else {
    $("#clone").remove();
    }
}
$(window).scroll(moveScroll);


	 $(function(){ 

		

		  $('.first_name').autocomplete({

		source: function( request, response ) {

  		$.ajax({

  			url : '<?php echo site_url('people/autocomplete');?>',

  			dataType: "json",

  			method: 'post',

			data: {

			   peoplefirstname: request.term,

			},

			 success: function( data ) {

				 response( $.map( data, function( item ) {

					 return {

						label: item.FirstName + ' '+ item.LastName ,

						value: item.FirstName ,

						data : item

					}

				}));

			}

  		});

  	},

  	autoFocus: true,

  	minLength: 0,

  	select: function( event, ui ) {	

		$('.last_name').val(ui.item.data.LastName);	

	}

  }); 



   $('.last_name').autocomplete({

		source: function( request, response ) {

  		$.ajax({

  			url : '<?php echo site_url('people/autocomplete');?>',

  			dataType: "json",

  			method: 'post',

			data: {

			   peoplelastname: request.term,

			},

			 success: function( data ) {

				 response( $.map( data, function( item ) {

					return {

					label: item.FirstName + ' '+ item.LastName ,

					value: item.LastName ,

					data : item

					}

				}));

			}

  		});

  	},

  	autoFocus: true,	      	

  	minLength: 0,

  	select: function( event, ui ) {	

		$('.first_name').val(ui.item.data.FirstName);

	}	 

  });

  //people_type_salesmanager
		$('#people_type_salesmanager').on('change', function(e){

			if($(this).prop('checked'))

			{

				//$('#people_type_hidden_manager').val(1);
$('#people_type_hidden_salesmanager').val(1);
				$("#PeopleSearchForm").submit();

			} else {

				//$('#people_type_hidden_manager').val(0);
$('#people_type_hidden_salesmanager').val(0);

				$("#PeopleSearchForm").submit();

			}

		});

		$('#people_type_subcontractor').on('change', function(e){

			if($(this).prop('checked'))

			{	

				$('#people_type_hidden_subcontractor').val(1);

				$("#PeopleSearchForm").submit();

			} else {

				$('#people_type_hidden_subcontractor').val(0);

				$("#PeopleSearchForm").submit();

			}

		});

		$('#people_type_salesperson').on('change', function(e){

			if($(this).prop('checked'))

			{				

				$('#people_type_hidden_salesperson').val(1);

				$("#PeopleSearchForm").submit();

			} else {

				$('#people_type_hidden_salesperson').val(0);

				$("#PeopleSearchForm").submit();

			}

		});

		$('#people_type_insuranceadjuster').on('change', function(e){

			if($(this).prop('checked'))

			{				

				$('#people_type_hidden_insuranceadjuster').val(1);

				$("#PeopleSearchForm").submit();

			} else {

				$('#people_type_hidden_insuranceadjuster').val(0);

				$("#PeopleSearchForm").submit();

			}

		});

		

		$('#people_type_owner').on('change', function(e){

			if($(this).prop('checked'))

			{				

				$('#people_type_hidden_owner').val(1);

				$("#PeopleSearchForm").submit();

			} else {

				$('#people_type_hidden_owner').val(0);

				$("#PeopleSearchForm").submit();

			}

		});
		
		$('#people_type_generalmanager').on('change', function(e){

			if($(this).prop('checked'))

			{				

				$('#people_type_hidden_generalmanager').val(1);

				$("#PeopleSearchForm").submit();

			} else {

				$('#people_type_hidden_generalmanager').val(0);

				$("#PeopleSearchForm").submit();

			}

		});
		
		$('#people_type_accountant').on('change', function(e){

			if($(this).prop('checked'))

			{				

				$('#people_type_hidden_accountant').val(1);

				$("#PeopleSearchForm").submit();

			} else {

				$('#people_type_hidden_accountant').val(0);

				$("#PeopleSearchForm").submit();

			}

		});

		

		var showSearch = '<?php echo $showSearchForm;?>';

		if(showSearch==1){

			$( "#SearchFormArea" ).show();

			$( ".advance_search_box_1" ).hide();

		}else{

			$( "#SearchFormArea" ).hide();

		}

		$( "#SearchFormShow, .shprc" ).click(function() {

			$( "#SearchFormArea" ).slideToggle( "slow" );

				$( ".advance_search_box_1" ).slideToggle("slow" );

		});

		$( "#SearchFormHide, .shprc,.SearchCancel" ).click(function() {

			$( "#SearchFormArea" ).slideToggle( "slow" );	

			if(showSearch==0){

				$( ".advance_search_box_1" ).slideToggle("slow" );

			}else{

				$( ".advance_search_box_1" ).slideDown();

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



	 });



	function deletepeople() {

		if (confirm("Are you sure you want to delete this people ?")) {

		return true;

		}

		return false;

	}
	function resendEmail() {

		if (confirm("Are you sure you want to resend email ?")) {

		return true;

		}

		return false;

	}
	function deletekey() {

		if (confirm("Are you sure you want to delete this key ?")) {

		return true;

		}

		return false;

	}

	

	function export_data()

	{

	    $.ajax({

			

			  type:'POST',

			  data:{},

			  url:'<?php echo site_url('people/export_people_data') ?>',

			  success:function(){

				  

			 }

		});	

	}

	

	

	  $(document).on("change", "#avatar", function()

	              {					 

		           	

		            

		            

				    var file_data = $(this).prop("files")[0];   // Getting the properties of file from file field

					

					var form_data = new FormData();                  // Creating object of FormData class

							

							form_data.append("import_csv", file_data);             // Appending parameter named file with properties of file_field to form_data

							//form_data.append("user_id", 123);                 // Adding extra parameters to form_data

							$.ajax({

										url: "<?php echo site_url('people/Import_people'); ?>",							

										cache: false,

										contentType: false,

										processData: false,

										data: form_data,                         // Setting the data attribute of ajax with file_data

										type: 'post',

										success:function(resp)

										{

											

											console.log(resp);

											$('#myModalimport').html(resp).modal();	

											$('.modal-dialog').css('width', '1220px');

										}

							   });

						

                   });

</script>

<div id="vendorpage">

  <div class="maintopbg vendorbg1">

    <div class="container text-center">

      <div class="page-name-display">

        <h2>People <strong>Management</strong></h2>

      </div>

      <div class="text-left page-name-btns">
		<?php if($_GET['debug']==1){ ?>
        <input type="button" name="SearchFormShow" id="SearchFormShow" value="Advanced Search" class="btn redbtn btn-action"/>
		<?php } ?>
        <?php 



			 if(check_privileges('Add-People')==true){ 

			 if($user_role_id == USER_ROLE_FREE_USER && $totalcount >= FREE_USER_ADD_LIMIT ){ ?>

        <a id="row_modal_1" href="#" onclick="ShowFreeUserLimitMessage('People')" class="btn greenbtn smallbtn btn-action" data-id="Add" data-toggle="modal" data-target="#myModal_Add">Add </a>

        <?php }else{ ?>

        <a href="<?php echo site_url('add-people');?>" class="btn greenbtn btn-action">Add</a>

        <?php } } ?>

      </div>

      <div class="clear invis"></div>

    </div>

  </div>

  <div class="custom-change-width">

    <?php include 'searchpeopleform.php' ; ?>

  </div>

  <div class="container text-center">

    <div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div>
    <?php 



			// if(check_privileges('Add-People')==true){ 

			// if($user_role_id == USER_ROLE_FREE_USER && $totalcount >= FREE_USER_ADD_LIMIT ){ ?>

        <!-- <a id="row_modal_1" href="#" onclick="ShowFreeUserLimitMessage('People')" class="btn blackbtn smallbtn btn-action btn-mngnnoo" data-id="Add" data-toggle="modal" data-target="#myModal_Add">Add </a>

      <?php //}else{ ?>

      <a href="<?php //echo site_url('add-people');?>" class="btn blackbtn btn-action btn-mngnno">Add</a>-->

        <?php //} } ?>
    <div class="outerOfpgintn">
    <div class="row">
    	<div class="col-sm-60">
    		<div class="check_filters">

		        <form name="PeopleSearchForm" id="PeopleSearchForm" action="" method="get" class="zpeopleform">

		          <?php
				  
		foreach($CompanyRole as $comRole) {

			$value = strtolower(str_replace(" ","",$comRole['Name']));

			$checked_people_type = 'checked="checked"';

			$hiddenValue = '1';

			if(isset($_GET['people_type_hidden_'.strtolower($value)]) && $_GET['people_type_hidden_'.strtolower($value)]=='0'){	

				$checked_people_type = '';

				$hiddenValue = '0';

			}

			?>

		          <div class="check_filter_sub">

		            <input type="checkbox" name="people_type_<?php echo strtolower($value);?>" id="people_type_<?php echo strtolower($value);?>"   <?php echo $checked_people_type ;?>  class="check_people" >

		            <?php echo $comRole['Label'];?>

		            <input type="hidden" name="people_type_hidden_<?php echo strtolower($value);?>" id="people_type_hidden_<?php echo strtolower($value);?>" value="<?php echo $hiddenValue?>">

		          </div>

		          <?php }	?>

		        </form>
		      </div>
    	</div>
    	<div class="col-sm-20">
			<div class="pagination-custom"><?php echo $paginglinks;?></div>
    	</div>
	    <div class="col-sm-20 text-right">
	    	<div class="display_paging regular_font"><?php echo "Displaying $paging_result_start - $paging_result_end of $paging_result_total";?></div>
	    </div>
    </div>




    <div class="row">
      <div class='col-sm-20 text-left'>

		   <input id="avatar" type="file" name="import_csv" style='display:none;'  accept=".csv" />

		     <a id="upload" href="#" class="btn greenbtn" onclick="$('#avatar').click();">Import Csv</a> &nbsp; 

        <a class="btn greenbtn btn-action" href="<?php echo site_url('people/export_people_data') ?>">Export Csv</a>        

        </div>
		<?php if($_GET['debug']==1){ ?>
       <div class="col-sm-60">
       	<div class="aplhaAbhtsSort">

            <?php 

	foreach (range('A', 'Z') as $char) { 

	        $seletedAlphaclass = 'Alpha';

			if($this->input->get('keyword')==$char){

				$seletedAlphaclass ="Alphaactive";

			}

	?>

            <a href="<?php echo site_url('people-management'.$SearchPaging."&keyword=".$char);?>" class="<?php echo $seletedAlphaclass;?>"><?php echo $char;?></a>

            <?php };?>

          </div>
       </div> 
	   <?php } ?>
      <div class="col-sm-20 text-right"><div class="drop_filters"><?php echo paginationDropdown();?></div></div>
    </div>
    </div>

    <div class="table-responsive">

      <div class="mobile_only_table mobile_accordian">

        <div class="table_head_parent">

          <div class="txtalighright table_row">

            <div width="20%" style="min-width:130px;" class="table_head"><a href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=name&sortorder='.$sortOrderName);?>" title="Click to Sort By Name" class="jc_black_link" > Name

              <?php if($sortOrderName=='asc' &&  $showCursorName=='on') { ?>

              <i class="fa fa-sort-asc text-right"></i>

              <?php } elseif($sortOrderName=='desc' &&  $showCursorName=='on' ) { ?>

              <i class="fa fa-caret-up"></i>

              <?php } else {} ?>

              </a></div>

            <div width="10%" class="table_head" style="min-width:130px;"><a class="jc_black_link" href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=emailaddress&sortorder='.$sortOrderEmailAddress);?>" title="Click to Sort By Email Address">Email Address

              <?php if($sortOrderEmailAddress=='asc' &&  $showCursorEmailAddress=='on') { ?>

              <i class="fa fa-sort-asc text-right"></i>

              <?php } elseif($sortOrderEmailAddress=='desc' &&  $showCursorEmailAddress=='on') { ?>

              <i class="fa fa-caret-up"></i>

              <?php } ?>

              </a></div>

            <div class="table_head" width="10%" style="min-width:120px;"> <a class="jc_black_link" href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=typed&sortorder='.$sortOrderType);?>" title="Click to Sort By Email Address">Type<?php if($sortOrderType=='asc' &&  $showCursorType=='on') { ?>
              <i class="fa fa-sort-asc text-right"></i>
              <?php } elseif($sortOrderType=='desc' &&  $showCursorType=='on') { ?>
              <i class="fa fa-caret-up"></i><?php } ?></a></div>

            <?php /*<th width="10%" style="min-width:120px;"><a class="jc_black_link" href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=address&sortorder='.$sortOrderAddress);?>" title="Click to Sort By Address">Address <?php if($sortOrderAddress=='asc' &&  $showCursorAddress=='on') { ?><i class="fa fa-sort-asc text-right"></i><?php } elseif($sortOrderAddress=='desc' &&  $showCursorAddress=='on') { ?><i class="fa fa-caret-up"></i> <?php } ?></a></th>



  <th width="7%" style="min-width:80px;"><a class="jc_black_link"  href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=city&sortorder='.$sortOrderCity);?>" title="Click to Sort By City">City <?php if($sortOrderCity=='asc' &&  $showCursorCity=='on') { ?><i class="fa fa-sort-asc text-right"></i><?php } elseif($sortOrderCity=='desc' &&  $showCursorCity=='on') {  ?><i class="fa fa-caret-up"></i> <?php } ?></a></th>







  <th width="7%" style="min-width:40px;"><a  class="jc_black_link" href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=state&sortorder='.$sortOrderState);?>" title="Click to Sort By State">State <?php if($sortOrderState=='asc' &&  $showCursorState=='on') { ?><i class="fa fa-sort-asc text-right"></i><?php } elseif($sortOrderState=='desc' &&  $showCursorState=='on') { ?><i class="fa fa-caret-up"></i> <?php } ?></a></th>



  <th width="5%" style="min-width:40px;"><a class="jc_black_link"  href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=zip&sortorder='.$sortOrderZip);?>" title="Click to Sort By Zip">Zip <?php if($sortOrderZip=='asc' &&  $showCursorZip=='on') { ?><i class="fa fa-sort-asc text-right"></i><?php } elseif($sortOrderZip=='desc' &&  $showCursorZip=='on') { ?><i class="fa fa-caret-up"></i> <?php } ?></a></th>*/?>

            <div width="10%" style="min-width:130px;" class="table_head"><a class="jc_black_link"  href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=phone&sortorder='.$sortOrderNumber);?>" title="Click to Sort By Number">Phone #

              <?php if($sortOrderNumber=='asc' &&  $showCursorNumber=='on') { ?>

              <i class="fa fa-sort-asc text-right"></i>

              <?php } elseif($sortOrderNumber=='desc' &&  $showCursorNumber=='on') { ?>

              <i class="fa fa-caret-up"></i>

              <?php } ?>

              </a></div>

            <div width="20%" style="min-width:150px;" class="table_head"><a  class="jc_black_link" href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=notes&sortorder='.$sortOrderNotes);?>" title="Click to Sort By Notes">Notes

              <?php if($sortOrderNotes=='asc' &&  $showCursorNotes=='on') { ?>

              <i class="fa fa-sort-asc text-right"></i>

              <?php } else if($sortOrderNotes=='desc' &&  $showCursorNotes=='on') {  ?>

              <i class="fa fa-caret-up"></i>

              <?php } ?>

              </a></div>

            <?php if(check_privileges('assign-sales-manager-people')==true){

					if($this->session->userdata('UserRoleID')!=USER_ROLE_ADMINISTRATOR) {

			?>

            <div style="min-width:130px;" class="table_head">Sales Manager</div>

            <?php } } ?>

            <div class="table_head" style="min-width:130px;" >Action</div>

          </div>

        </div>

        <div class="table_data_parent">

          <div class="accordion">

            <?php



//pr($peopleRecords); die;





if(check_privileges('people')==true){

		if(isset($peopleRecords) && $peopleRecords!="") { 



			foreach($peopleRecords as $record){

$People_type = $record['company_role'];

				if($record['EmailAddress'] != 'NULL')

				 {

				  $emailaddress = mailto($record['EmailAddress'], $record['EmailAddress']);

				 }else{

				 	$emailaddress='';

				 }



		?>

            <h3><i><?php echo $People_type; ?></i><span><?php echo $record['FirstName'].' '.$record['LastName'];?></span></h3>

            <div class="table_row">

              <div class="table_data" scope="row" onclick="selectRow('<?php echo $record['PersonID'] ?>')" 

  id="<?php echo $record['PersonID'] ?>"><a href="<?php echo site_url('people/view/');?>/<?php echo $record['PersonID']?>"> <?php echo $record['FirstName'].' '.$record['LastName'];?></a></div>

              <div class="table_data" scope="row" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><?php echo $emailaddress; ?></div>

              <div class="text-success table_data" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><a class="nocolor" href="#" data-toggle="tooltip" title="<?php echo $record['AssignedCompanyRole'];?>"> <?php echo $People_type; ?> </a></div>

              <?php /*<td class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')"> <?php echo $record['AddressLine1'];?></td>



  <td class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')">  <?php echo $record['City'];?></td>



		    <td class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')">  <?php echo $record['State'];?></td>



  <td class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')"> <?php echo $record['Zip'];?></td>*/?>

              <div id="<?php echo $record['PersonID'] ?>" class="text-success table_data" onclick="selectRow('<?php echo $record['PersonID'] ?>')">

                <?php  if($record['Number']!=""){



			  if($record['AreaCode']!=""){



				  echo '('.$record['AreaCode'].')-';



			  }



			  echo $record['Number'];



		  }?>

              </div>

              <div id="<?php echo $record['PersonID'] ?>" class="text-success table_data" onclick="selectRow('<?php echo $record['PersonID'] ?>')"><?php echo $record['Note']	;?></div>

              <?php if($this->session->userdata('UserRoleID')!=USER_ROLE_ADMINISTRATOR) { ?>

              <div class="text-success table_data" >

                <?php

			 if(check_privileges('assign-sales-manager-people')==true){ 

				if($People_type == 'Sales Person' && $this->session->userdata('UserRoleID')!=USER_ROLE_ADMINISTRATOR) { ?>

                <select class="form-control"  name="sales-manager[]" onChange="assign_manager_saleperson(this.value,'<?php echo $record['PersonID'];?>')" >

                  <option value=""></option>

                  <?php if(isset($managerList) && count($managerList)>0 && is_array($managerList)){

					foreach($managerList as $manager) {

					$selectedManager = '';

					if($manager['PersonID'] == $record['ManagerID'] ){

						$selectedManager = 'selected="selected"';

					}

					?>

                  <option value="<?php echo $manager['PersonID'];?>" <?php echo $selectedManager;?>><?php echo $manager['ManagerName'];?></option>

                  <?php }

				} ?>

                </select>

                <?php } }  ?>

              </div>

              <?php }?>

              <div style="vertical-align: middle;text-align:left;" class="text-muted table_data" id="<?php echo $record['PersonID'] ?>">

                <?php  /*<td>

		   <a href="<?php echo site_url('people/view/');?>/<?php echo $record['PersonID']?>"><i class="fa fa-search jc-view-icon" title="View People"></i></a></td>*/?>

                <?php  if(check_privileges('Edit-People')==true){ ?>

                <a href="<?php echo site_url('edit-people');?>/<?php echo $record['PersonID']?>" class="fa fa-edit table_ico yellow_ico" title="Edit"></a>

                <?php } ?>

                <?php  if(check_privileges('Delete-People')==true){ ?>

                <a href="<?php echo site_url('people/delete');?>/<?php echo $record['PersonID']?>" onclick="return deletepeople();" class="fa fa-close table_ico red_ico" title="Close"></a>

                <?php } ?>

                <?php  if(check_privileges('add-user')==true){ ?>

                <?php if($record['CompanyKeyID']=="" || $record['CompanyKeyID']==NULL) { ?>

                <a href="<?php echo site_url('people/adduser');?>/<?php echo $record['PersonID']?>" class="fa fa-user table_ico blue_ico" title="Issue Key"></a> </a>

                <?php } ?>

                <?php } ?>

                <div class="clear"></div>

              </div>

              <input type="hidden" name="PeopleUserID_<?php echo $record['PersonID']?>" id="PeopleUserID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleUserID']?>" >

              <input type="hidden" id="PeopleID_<?php echo $record['PersonID']?>"  name="PeopleID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleID']?>" >

            </div>

            <?php } }else { ?>

            <h3>No data found</h3>

            <div class="no_data_found table_row">

              <div class="table_data">No Records found in database </div>

            </div>

            <?php } } else { ?>

            <h3>No Permission</h3>

            <div class="no_data_found table_row">

              <div class="table_data">You have not permission to access of people list. </div>

            </div>

            <?php } ?>

          </div>

        </div>

      </div>
<div id="table-container">
      <table class="table zredstyle table-bordered table-striped nomar mobiletable desktop_table" id="vendorpagetop">

        <thead>

          <tr class="txtalighright">

            <th width="20%" style="min-width:130px;"><a href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=name&sortorder='.$sortOrderName);?>" title="Click to Sort By Name" class="jc_black_link" > Name

              <?php if($sortOrderName=='asc' &&  $showCursorName=='on') { ?>

              <i class="fa fa-sort-asc text-right"></i>

              <?php } elseif($sortOrderName=='desc' &&  $showCursorName=='on' ) { ?>

              <i class="fa fa-caret-up"></i>

              <?php } else {} ?>

              </a></th>

            <th width="10%" style="min-width:130px;"><a class="jc_black_link" href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=emailaddress&sortorder='.$sortOrderEmailAddress);?>" title="Click to Sort By Email Address">Email Address

              <?php if($sortOrderEmailAddress=='asc' &&  $showCursorEmailAddress=='on') { ?>

              <i class="fa fa-sort-asc text-right"></i>

              <?php } elseif($sortOrderEmailAddress=='desc' &&  $showCursorEmailAddress=='on') { ?>

              <i class="fa fa-caret-up"></i>

              <?php } ?>

              </a></th>

            <th width="10%" style="min-width:120px;">
			<a class="jc_black_link" href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=typed&sortorder='.$sortOrderType);?>" title="Click to Sort By Email Address">Type<?php if($sortOrderType=='asc' &&  $showCursorType=='on') { ?>
              <i class="fa fa-sort-asc text-right"></i>
              <?php } elseif($sortOrderType=='desc' &&  $showCursorType=='on') { ?>
              <i class="fa fa-caret-up"></i><?php } ?></a>
			 </th>

            <?php /*<th width="10%" style="min-width:120px;"><a class="jc_black_link" href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=address&sortorder='.$sortOrderAddress);?>" title="Click to Sort By Address">Address <?php if($sortOrderAddress=='asc' &&  $showCursorAddress=='on') { ?><i class="fa fa-sort-asc text-right"></i><?php } elseif($sortOrderAddress=='desc' &&  $showCursorAddress=='on') { ?><i class="fa fa-caret-up"></i> <?php } ?></a></th>



  <th width="7%" style="min-width:80px;"><a class="jc_black_link"  href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=city&sortorder='.$sortOrderCity);?>" title="Click to Sort By City">City <?php if($sortOrderCity=='asc' &&  $showCursorCity=='on') { ?><i class="fa fa-sort-asc text-right"></i><?php } elseif($sortOrderCity=='desc' &&  $showCursorCity=='on') {  ?><i class="fa fa-caret-up"></i> <?php } ?></a></th>







  <th width="7%" style="min-width:40px;"><a  class="jc_black_link" href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=state&sortorder='.$sortOrderState);?>" title="Click to Sort By State">State <?php if($sortOrderState=='asc' &&  $showCursorState=='on') { ?><i class="fa fa-sort-asc text-right"></i><?php } elseif($sortOrderState=='desc' &&  $showCursorState=='on') { ?><i class="fa fa-caret-up"></i> <?php } ?></a></th>



  <th width="5%" style="min-width:40px;"><a class="jc_black_link"  href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=zip&sortorder='.$sortOrderZip);?>" title="Click to Sort By Zip">Zip <?php if($sortOrderZip=='asc' &&  $showCursorZip=='on') { ?><i class="fa fa-sort-asc text-right"></i><?php } elseif($sortOrderZip=='desc' &&  $showCursorZip=='on') { ?><i class="fa fa-caret-up"></i> <?php } ?></a></th>*/?>

            <th width="10%" style="min-width:130px;"><a class="jc_black_link"  href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=phone&sortorder='.$sortOrderNumber);?>" title="Click to Sort By Number">Phone #

              <?php if($sortOrderNumber=='asc' &&  $showCursorNumber=='on') { ?>

              <i class="fa fa-sort-asc text-right"></i>

              <?php } elseif($sortOrderNumber=='desc' &&  $showCursorNumber=='on') { ?>

              <i class="fa fa-caret-up"></i>

              <?php } ?>

              </a></th>

            <th width="16%" style="min-width:150px;" ><a  class="jc_black_link" href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=notes&sortorder='.$sortOrderNotes);?>" title="Click to Sort By Notes">Notes

              <?php if($sortOrderNotes=='asc' &&  $showCursorNotes=='on') { ?>

              <i class="fa fa-sort-asc text-right"></i>

              <?php } else if($sortOrderNotes=='desc' &&  $showCursorNotes=='on') {  ?>

              <i class="fa fa-caret-up"></i>

              <?php } ?>

              </a></th>

            <?php if(check_privileges('assign-sales-manager-people')==true){

					if($this->session->userdata('UserRoleID')!=USER_ROLE_ADMINISTRATOR) {

			?>

            <th style="min-width:130px;" width="10%">
			<a class="jc_black_link" href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=sales_manager&sortorder='.$sortOrderSalesManager);?>" title="Click to Sort By Email Address">Sales Manager<?php if($sortOrderSalesManager=='asc' &&  $showCursorSalesManager=='on') { ?>
              <i class="fa fa-sort-asc text-right"></i>
              <?php } elseif($sortOrderSalesManager=='desc' &&  $showCursorSalesManager=='on') { ?>
              <i class="fa fa-caret-up"></i><?php } ?></a>
			</th>

            <?php } } ?>

            <th style="min-width:150px;" width="14%">Action</th>

          </tr>

        </thead>

        <tbody>

          <?php

//echo $this->db->last_query();die;

//pr($peopleRecords); die;





if(check_privileges('people')==true){

		if(isset($peopleRecords) && $peopleRecords!="") { 



			foreach($peopleRecords as $record){

$People_type = $record['company_role'];

				if($record['EmailAddress'] != 'NULL')

				 {

				  $emailaddress = mailto($record['EmailAddress'], $record['EmailAddress']);

				 }else{

				 	$emailaddress='';

				 }



		?>

          <tr>

            <td scope="row" onclick="selectRow('<?php echo $record['PersonID'] ?>')" 

  id="<?php echo $record['PersonID'] ?>"><a href="<?php echo site_url('people/view/');?>/<?php echo $record['PersonID']?>"> <?php echo $record['FirstName'].' '.$record['LastName'];?></a></td>

            <td scope="row" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><?php echo $emailaddress; ?></td>

            <td class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><a class="nocolor" href="#" data-toggle="tooltip" title="<?php echo $record['AssignedCompanyRole'];?>"> <?php echo $People_type; ?> </a></td>

            <?php /*<td class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')"> <?php echo $record['AddressLine1'];?></td>



  <td class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')">  <?php echo $record['City'];?></td>



		    <td class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')">  <?php echo $record['State'];?></td>



  <td class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')"> <?php echo $record['Zip'];?></td>*/?>

            <td id="<?php echo $record['PersonID'] ?>" class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')"><?php  if($record['Number']!=""){



			  if($record['AreaCode']!=""){



				  echo '('.$record['AreaCode'].')-';



			  }



			  echo $record['Number'];



		  }?></td>

            <td id="<?php echo $record['PersonID'] ?>" class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')"><?php echo $record['Note']	;?></td>

            <?php if($this->session->userdata('UserRoleID')!=USER_ROLE_ADMINISTRATOR) { ?>

            <td class="text-success" ><?php

			 if(check_privileges('assign-sales-manager-people')==true){ 

				if($People_type == 'Sales Person' && $this->session->userdata('UserRoleID')!=USER_ROLE_ADMINISTRATOR) { ?>

              <select class="form-control"  name="sales-manager[]" onChange="assign_manager_saleperson(this.value,'<?php echo $record['PersonID'];?>')" >

                <option value=""></option>

                <?php if(isset($managerList) && count($managerList)>0 && is_array($managerList)){

					foreach($managerList as $manager) {

					$selectedManager = '';

					if($manager['PersonID'] == $record['ManagerID'] ){

						$selectedManager = 'selected="selected"';

					}

					?>

                <option value="<?php echo $manager['PersonID'];?>" <?php echo $selectedManager;?>><?php echo $manager['ManagerName'];?></option>

                <?php }

				} ?>

              </select>

              <?php } }  ?></td>

            <?php }?>

            <td style="vertical-align: middle;text-align:left;" class="text-muted" id="<?php echo $record['PersonID'] ?>"><?php  /*<td>

		   <a href="<?php echo site_url('people/view/');?>/<?php echo $record['PersonID']?>"><i class="fa fa-search jc-view-icon" title="View People"></i></a></td>*/?>

              <?php  if(check_privileges('Edit-People')==true){ ?>

              <a href="<?php echo site_url('edit-people');?>/<?php echo $record['PersonID']?>" class="fa fa-edit table_ico yellow_ico" title="Edit"></a>

              <?php } ?>

              <?php  if(check_privileges('Delete-People')==true){ ?>

              <a href="<?php echo site_url('people/delete');?>/<?php echo $record['PersonID']?>" onclick="return deletepeople();" class="fa fa-close table_ico red_ico" title="Close"></a>

              <?php } ?>

              <?php  if(check_privileges('add-user')==true){ ?>

               <?php if($record['CompanyKeyID']=="" || $record['CompanyKeyID']==NULL) { ?>

              <a href="<?php echo site_url('people/adduser');?>/<?php echo $record['PersonID']?>" class="fa fa-user table_ico blue_ico" title="Issue Key"></a> </a>

              <?php }else { 
				if($record['IssuedTo'] == NULL || $record['IssuedTo'] == '' ) {
			  ?>
			 <a href="<?php echo site_url('people/resendKeyEmail');?>/<?php echo $record['PersonID']?>" class="table_ico fa fa-envelope yellow_ico" title="Resend Email" onclick="return resendEmail();"></a> 
			  <a href="<?php echo site_url('people/deleteCompanyKey');?>/<?php echo $record['PersonID']?>" class="fa fa-close table_ico red_ico" title="Delete User Key" onclick="return deletekey();"></a> 
              <?php } }
			  if($record['CompanyKeyID']>0){
			  ?>
			  <a href="<?php echo site_url('cards/change_key_permission?action=change_key&to_user_id='.$record['IssuedTo'].'&CompanyKeyID='.$record['CompanyKeyID']);?>" title="Change Key Permission" ><i class="fa fa-key table_ico red_ico" aria-hidden="true"></i></a> 
			
			  <?php
			  }
			  } ?>

              <div class="clear"></div></td>

            <input type="hidden" name="PeopleUserID_<?php echo $record['PersonID']?>" id="PeopleUserID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleUserID']?>" >

            <input type="hidden" id="PeopleID_<?php echo $record['PersonID']?>"  name="PeopleID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleID']?>" >

          </tr>

          <?php } }else { ?>

          <tr class="no_data_found">

            <td class="text-success" colspan="10" align="center" style="text-align:center">No Records found in database </td>

          </tr>

          <?php } } else { ?>

          <tr class="no_data_found">

            <td class="text-success" colspan="11" align="center" style="text-align:center">You have not permission to access of people list. </td>

          </tr>

          <?php } ?>

        </tbody>

      </table>
<div id="bottom_anchor"></div>
      </div>
      <div class="row top-margin">

        <div class="col-sm-20"><div class="pagination-custom"><?php echo $paginglinks;?></div></div>

        <div class="col-sm-60 text-center">
		  <?php if($_GET['debug']==1){ ?>
          <div class="alpha_filters">

            <div class="aplhaAbhtsSort">

              <?php 

	foreach (range('A', 'Z') as $char) { 

	$seletedAlphaclass = 'Alpha';

			if($this->input->get('keyword')==$char){

				$seletedAlphaclass ="Alphaactive";

			}

	?>

              <a href="<?php echo site_url('people-management'.$SearchPaging."&keyword=".$char);?>" class="<?php echo $seletedAlphaclass;?>"><?php echo $char;?></a>

              <?php };?>

            </div>

          </div>
		  <?php } ?>
        </div>

        <div class="col-sm-20 text-right"><div class="display_paging regular_font"><?php echo "Displaying $paging_result_start - $paging_result_end of $paging_result_total";?></div>
        </div>

      </div>
      <div class="clear"></div>
      <div class="add_deletepaging actionCstm postnRelatve row">

        <div class="col-md-100 advance-search">
		  <?php if($_GET['debug']==1){ ?>
          <input type="button" name="SearchFormShowBottom" id="SearchFormShowBottom" value="Advanced Search" class="btn redbtn smallbtn btn-action pull-left"/>
		  <?php } ?>

          <?php if(check_privileges('add-people')==true){ 

	if($user_role_id == USER_ROLE_FREE_USER && $totalcount >= FREE_USER_ADD_LIMIT ){ ?>

          <a id="row_modal_1" href="#" onclick="ShowFreeUserLimitMessage('People')" class="btn greenbtn smallbtn btn-action pull-right" data-id="Add" data-toggle="modal" data-target="#myModal_Add">Add </a>

          <?php }else{ ?>

          <a href="<?php echo site_url('add-people');?>" class="btn greenbtn smallbtn btn-action pull-right">Add</a>

          <?php } } ?>

        </div>

        <?php include 'searchpeopleformbottom.php';?>

      </div>

    </div>

  </div>

  <?php //include 'userjs.php';?>

  <script>

	$(document).ready(function(){

	  $('[data-toggle="tooltip"]').tooltip(); 

	  $(".peopleListTable td").click(function(){

	 var cid = $(this).attr('id');	 

	 if(cid!="" && cid!=undefined) {

		  window.location='<?php echo site_url('people/view/');?>'+'/'+cid;

	 }

}); 

});

function assign_manager_saleperson(ManagerID,SalePersonID){  



		jQuery(document).ajaxStart(function () {

			//show ajax indicator

				ajaxindicatorstart('loading data.. please wait..');

			}).ajaxStop(function () {

			//hide ajax indicator

				ajaxindicatorstop();

			});

    $.ajax({   

      type: "POST",   

      url:  "<?php echo site_url('ajaxdata/assign_manager_saleperson');?>",   

      data: {SalePersonID:SalePersonID,ManagerID:ManagerID},  

      success: function(resp){  

		$("#assigned_sales_person_list").html(resp);

        //$('#myModal_1').html(resp).modal();

      }   

    });   

   }

	</script> 

  <!-- Free User Add Limit -->

  <div class="modal fade" id="myModal_Add" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"> </div>

  <div class="modal fade" id="myModalimport"  tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" ></div>

</div>







