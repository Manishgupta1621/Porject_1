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
		$('#people_type_manager').on('change', function(e){
			if($(this).prop('checked'))
			{
				$('#people_type_hidden_manager').val(1);
				$("#PeopleSearchForm").submit();
			} else {
				$('#people_type_hidden_manager').val(0);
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
		if (confirm("Are you sure you want to delete this insurence company ?")) {
		return true;
		}
		return false;
	}

		</script>
<div id="vendorpage">
  <div class="maintopbg vendorbg1">
    <div class="container text-center">
      <div class="page-name-display">
        <h2>Insurance Companies <strong>Mangement</strong></h2>
      </div>
      <div class="text-left page-name-btns">
        <input type="button" name="SearchFormShow" id="SearchFormShow" value="Advanced Search" class="btn redbtn btn-action">
        <?php 

			 if(check_privileges('add-insurance_company')==true){ ?>
        <a href="<?php echo site_url('add-insurance-company');?>" class="btn greenbtn btn-action">Add</a>
        <?php } ?>
      </div>
      <div class="clear invis"></div>
    </div>
  </div>
  <div class="custom-change-width">
    <?php include 'searchpeopleform.php' ; ?>
  </div>
  <div class="container text-center">
    <div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div>
    <div class="col-md-90"></div>
    <div class="col-md-10 text-right margin-bottom-11 "> <?php echo paginationDropdown();?> </div>
    <div class="clear invis">&nbsp;</div>
    <div class="top-margin">
      <div class="mobile_only_table mobile_accordian">
        <div class="table_head_parent">
          <div class="table_row txtalighright">
            <div class="table_head"><a href="<?php echo site_url('insurance-company-management'.$SearchPaging.'&sortfield=name&sortorder='.$sortOrderName);?>" title="Click to Sort By Name" class="jc_black_link" > Name
              <?php if($sortOrderName=='asc' &&  $showCursorName=='on') { ?>
              <i class="fa fa-sort-asc text-right"></i>
              <?php } elseif($sortOrderName=='desc' &&  $showCursorName=='on' ) { ?>
              <i class="fa fa-caret-up"></i>
              <?php } else {} ?>
              </a></div>
            <div class="table_head"><a class="jc_black_link" href="<?php echo site_url('insurance-company-management'.$SearchPaging.'&sortfield=emailaddress&sortorder='.$sortOrderEmailAddress);?>" title="Click to Sort By Email Address">Email Address
              <?php if($sortOrderEmailAddress=='asc' &&  $showCursorEmailAddress=='on') { ?>
              <i class="fa fa-sort-asc text-right"></i>
              <?php } elseif($sortOrderEmailAddress=='desc' &&  $showCursorEmailAddress=='on') { ?>
              <i class="fa fa-caret-up"></i>
              <?php } ?>
              </a></div>
            <div class="table_head"><a class="jc_black_link" href="<?php echo site_url('insurance-company-management'.$SearchPaging.'&sortfield=address&sortorder='.$sortOrderAddress);?>" title="Click to Sort By Address">Address
              <?php if($sortOrderAddress=='asc' &&  $showCursorAddress=='on') { ?>
              <i class="fa fa-sort-asc text-right"></i>
              <?php } elseif($sortOrderAddress=='desc' &&  $showCursorAddress=='on') { ?>
              <i class="fa fa-caret-up"></i>
              <?php } ?>
              </a></div>
            <div class="table_head"><a class="jc_black_link"  href="<?php echo site_url('insurance-company-management'.$SearchPaging.'&sortfield=city&sortorder='.$sortOrderCity);?>" title="Click to Sort By City">City
              <?php if($sortOrderCity=='asc' &&  $showCursorCity=='on') { ?>
              <i class="fa fa-sort-asc text-right"></i>
              <?php } elseif($sortOrderCity=='desc' &&  $showCursorCity=='on') {  ?>
              <i class="fa fa-caret-up"></i>
              <?php } ?>
              </a></div>
            <div class="table_head"><a  class="jc_black_link" href="<?php echo site_url('insurance-company-management'.$SearchPaging.'&sortfield=state&sortorder='.$sortOrderState);?>" title="Click to Sort By State">State
              <?php if($sortOrderState=='asc' &&  $showCursorState=='on') { ?>
              <i class="fa fa-sort-asc text-right"></i>
              <?php } elseif($sortOrderState=='desc' &&  $showCursorState=='on') { ?>
              <i class="fa fa-caret-up"></i>
              <?php } ?>
              </a></div>
            <div class="table_head"><a class="jc_black_link"  href="<?php echo site_url('insurance-company-management'.$SearchPaging.'&sortfield=zip&sortorder='.$sortOrderZip);?>" title="Click to Sort By Zip">Zip
              <?php if($sortOrderZip=='asc' &&  $showCursorZip=='on') { ?>
              <i class="fa fa-sort-asc text-right"></i>
              <?php } elseif($sortOrderZip=='desc' &&  $showCursorZip=='on') { ?>
              <i class="fa fa-caret-up"></i>
              <?php } ?>
              </a></div>
            <div class="table_head"><a class="jc_black_link"  href="<?php echo site_url('insurance-company-management'.$SearchPaging.'&sortfield=phone&sortorder='.$sortOrderNumber);?>" title="Click to Sort By Number">Phone #
              <?php if($sortOrderNumber=='asc' &&  $showCursorNumber=='on') { ?>
              <i class="fa fa-sort-asc text-right"></i>
              <?php } elseif($sortOrderNumber=='desc' &&  $showCursorNumber=='on') { ?>
              <i class="fa fa-caret-up"></i>
              <?php } ?>
              </a></div>
            <div class="table_head">Action</div>
          </div>
        </div>
        <div class="table_data_parent">
          <div class="accordion">
            <?php

//pr($peopleRecords); die;
if(check_privileges('list-insurance-company')==true){
		if(isset($InsuranceRecords) && $InsuranceRecords!="") { 

			foreach($InsuranceRecords as $record){

				if($record['EmailAddress'] != 'NULL')
				 {
				  $emailaddress = mailto($record['EmailAddress'], $record['EmailAddress']);
				 }else{
				 	$emailaddress='';
				 }

		?>
            <h3><span><?php echo $record['Name'];?></span><i><?php echo $emailaddress; ?></i></h3>
            <div class="table_row">
              <div class="table_data" scope="row"><?php echo $record['Name'];?></div>
              <div class="table_data" scope="row" ><?php echo $emailaddress; ?></div>
              <div class="table_data"><?php echo $record['AddressLine1'];?></div>
              <div class="table_data"><?php echo $record['City'];?></div>
              <div class="table_data"><?php echo $record['State'];?></div>
              <div class="table_data"><?php echo $record['Zip'];?></div>
              <div class="table_data">
                <?php  if($record['Number']!=""){

			  if($record['AreaCode']!=""){

				  echo '('.$record['AreaCode'].')-';

			  }

			  echo $record['Number'];

		  }?>
              </div>
              <div class="table_data">
                <?php  if(check_privileges('edit-insurance-company')==true){ ?>
                <a href="<?php echo site_url('edit-insurance-company');?>/<?php echo $record['InsCompanyID']?>"><i class="fa fa-edit table_ico yellow_ico" title="Edit"></i> </a>
                <?php } ?>
                <?php  if(check_privileges('delete-insurance-company')==true){ ?>
                <a href="<?php echo site_url('insurancecompany/delete');?>/<?php echo $record['InsCompanyID']?>" onclick="return deletepeople();"><i class="fa fa-close table_ico red_ico"  title="Delete"></i></a>
                <?php } ?>
                <div class="clear"></div>
              </div>
            </div>
            <?php } }else { ?>
            <h3>No data found</h3>
            <div class="no_data_found table_row">
              <div class="table_data">No Records found in database </div>
            </div>
            <?php } } else { ?>
            <h3>No data found</h3>
            <div class="no_data_found table_row">
              <div class="table_data">You have not permission to access of insurance company list. </div>
            </div>
            <?php } ?>
          </div>
        </div>
      </div>
      <div class="mobile_pagination top-margin"><?php echo $paginglinks;?></div>
      <table class="table zredstyle table-bordered table-striped nomar mobiletable desktop_table" id="vendorpagetop">
        <thead>
          <tr class="txtalighright">
            <th width="20%" style="min-width:130px;"><a href="<?php echo site_url('insurance-company-management'.$SearchPaging.'&sortfield=name&sortorder='.$sortOrderName);?>" title="Click to Sort By Name" class="jc_black_link" > Name
              <?php if($sortOrderName=='asc' &&  $showCursorName=='on') { ?>
              <i class="fa fa-sort-asc text-right"></i>
              <?php } elseif($sortOrderName=='desc' &&  $showCursorName=='on' ) { ?>
              <i class="fa fa-caret-up"></i>
              <?php } else {} ?>
              </a></th>
            <th width="15%" style="min-width:130px;"><a class="jc_black_link" href="<?php echo site_url('insurance-company-management'.$SearchPaging.'&sortfield=emailaddress&sortorder='.$sortOrderEmailAddress);?>" title="Click to Sort By Email Address">Email Address
              <?php if($sortOrderEmailAddress=='asc' &&  $showCursorEmailAddress=='on') { ?>
              <i class="fa fa-sort-asc text-right"></i>
              <?php } elseif($sortOrderEmailAddress=='desc' &&  $showCursorEmailAddress=='on') { ?>
              <i class="fa fa-caret-up"></i>
              <?php } ?>
              </a></th>
            <th width="25%" style="min-width:120px;"><a class="jc_black_link" href="<?php echo site_url('insurance-company-management'.$SearchPaging.'&sortfield=address&sortorder='.$sortOrderAddress);?>" title="Click to Sort By Address">Address
              <?php if($sortOrderAddress=='asc' &&  $showCursorAddress=='on') { ?>
              <i class="fa fa-sort-asc text-right"></i>
              <?php } elseif($sortOrderAddress=='desc' &&  $showCursorAddress=='on') { ?>
              <i class="fa fa-caret-up"></i>
              <?php } ?>
              </a></th>
            <th width="10%" style="min-width:80px;"><a class="jc_black_link"  href="<?php echo site_url('insurance-company-management'.$SearchPaging.'&sortfield=city&sortorder='.$sortOrderCity);?>" title="Click to Sort By City">City
              <?php if($sortOrderCity=='asc' &&  $showCursorCity=='on') { ?>
              <i class="fa fa-sort-asc text-right"></i>
              <?php } elseif($sortOrderCity=='desc' &&  $showCursorCity=='on') {  ?>
              <i class="fa fa-caret-up"></i>
              <?php } ?>
              </a></th>
            <th width="10%" style="min-width:40px;"><a  class="jc_black_link" href="<?php echo site_url('insurance-company-management'.$SearchPaging.'&sortfield=state&sortorder='.$sortOrderState);?>" title="Click to Sort By State">State
              <?php if($sortOrderState=='asc' &&  $showCursorState=='on') { ?>
              <i class="fa fa-sort-asc text-right"></i>
              <?php } elseif($sortOrderState=='desc' &&  $showCursorState=='on') { ?>
              <i class="fa fa-caret-up"></i>
              <?php } ?>
              </a></th>
            <th width="10%" style="min-width:40px;"><a class="jc_black_link"  href="<?php echo site_url('insurance-company-management'.$SearchPaging.'&sortfield=zip&sortorder='.$sortOrderZip);?>" title="Click to Sort By Zip">Zip
              <?php if($sortOrderZip=='asc' &&  $showCursorZip=='on') { ?>
              <i class="fa fa-sort-asc text-right"></i>
              <?php } elseif($sortOrderZip=='desc' &&  $showCursorZip=='on') { ?>
              <i class="fa fa-caret-up"></i>
              <?php } ?>
              </a></th>
            <th width="10%" style="min-width:130px;"><a class="jc_black_link"  href="<?php echo site_url('insurance-company-management'.$SearchPaging.'&sortfield=phone&sortorder='.$sortOrderNumber);?>" title="Click to Sort By Number">Phone #
              <?php if($sortOrderNumber=='asc' &&  $showCursorNumber=='on') { ?>
              <i class="fa fa-sort-asc text-right"></i>
              <?php } elseif($sortOrderNumber=='desc' &&  $showCursorNumber=='on') { ?>
              <i class="fa fa-caret-up"></i>
              <?php } ?>
              </a></th>
            <th style="min-width:130px;text-align:left;">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php

//pr($peopleRecords); die;
if(check_privileges('list-insurance-company')==true){
		if(isset($InsuranceRecords) && $InsuranceRecords!="") { 

			foreach($InsuranceRecords as $record){

				if($record['EmailAddress'] != 'NULL')
				 {
				  $emailaddress = mailto($record['EmailAddress'], $record['EmailAddress']);
				 }else{
				 	$emailaddress='';
				 }

		?>
          <tr>
            <td scope="row"><?php echo $record['Name'];?></td>
            <td scope="row" ><?php echo $emailaddress; ?></td>
            <td class="text-success" ><?php echo $record['AddressLine1'];?></td>
            <td class="text-success" ><?php echo $record['City'];?></td>
            <td class="text-success" ><?php echo $record['State'];?></td>
            <td class="text-success"><?php echo $record['Zip'];?></td>
            <td class="text-success" ><?php  if($record['Number']!=""){

			  if($record['AreaCode']!=""){

				  echo '('.$record['AreaCode'].')-';

			  }

			  echo $record['Number'];

		  }?></td>
            <td style="vertical-align: middle;text-align:left;" class="text-muted"><?php  if(check_privileges('edit-insurance-company')==true){ ?>
              <a href="<?php echo site_url('edit-insurance-company');?>/<?php echo $record['InsCompanyID']?>"><i class="fa fa-edit table_ico yellow_ico" title="Edit"></i> </a>
              <?php } ?>
              <?php  if(check_privileges('delete-insurance-company')==true){ ?>
              <a href="<?php echo site_url('insurancecompany/delete');?>/<?php echo $record['InsCompanyID']?>" onclick="return deletepeople();"><i class="fa fa-close table_ico red_ico"  title="Delete"></i></a>
              <?php } ?></td>
          </tr>
          <?php } }else { ?>
          <tr class="no_data_found">
            <td    class="text-success" colspan="10" align="center" style="text-align:center">No Records found in database </td>
          </tr>
          <?php } } else { ?>
          <tr class="no_data_found">
            <td    class="text-success" colspan="11" align="center" style="text-align:center">You have not permission to access of insurance company list. </td>
          </tr>
          <?php } ?>
          <tr class="no_data_found">
            <td    class="text-success" colspan="11" align="center" style="text-align:center"><?php echo $paginglinks;?></td>
          </tr>
        </tbody>
      </table>
      <div class="clear"></div>
      <div class="fright martop6"> <?php echo "Displaying $paging_result_start - $paging_result_end of $paging_result_total";?> </div>
    </div>
    <div class="add_deletepaging martop actionCstm postnRelatve">
      <div class="col-md-28 advance-search">
        <input type="button" name="SearchFormShowBottom" id="SearchFormShowBottom" value="Advanced Search" class="btn redbtn smallbtn btn-action">
        <?php if(check_privileges('add-insurance-company')==true){ ?>
        <a href="<?php echo site_url('add-insurance-company');?>" class="btn greenbtn smallbtn btn-action btn-mngnnoo">Add</a>
        <?php } ?>
      </div>
      <?php include 'searchpeopleformbottom.php';?>
    </div>
  </div>
</div>
