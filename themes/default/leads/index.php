<?php $showSearchForm = 0;
if(isset($_GET['submit']) && $_GET['submit']!="" && $_GET['formtype']!="bottom"){
	$showSearchForm = true;
	}
$showSearchFormBottom = 0;
if(isset($_GET['submit']) && $_GET['submit']!="" && $_GET['formtype']=="bottom"){
	$showSearchFormBottom = true;
}
?>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery-1.10.2.js"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.js"></script>
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.css">
<link rel="stylesheet" type="text/css" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.min.css" >
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.min.js"></script>
<script type="text/javascript">	
	$(document).ready(function() {

// Datepicker Popups calender to Choose date.
	$(function() {		$("#start_date").datepicker();
		$( "#start_date" ).datepicker( "option", "dateFormat", "dd/mm/y" );
		$("#end_date").datepicker();
		$( "#end_date" ).datepicker( "option", "dateFormat", "dd/mm/y" );
	});
	$(function(){   
		var showSearch = '<?php echo $showSearchForm;?>';
		var showSearchBottom = '<?php echo $showSearchFormBottom;?>';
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
		if(showSearchBottom==1){
			$( "#SearchFormAreaBottom" ).show();
			$( ".advance-search-bottom" ).hide();
		}else{
			$( "#SearchFormAreaBottom" ).hide();
		}

		

		$( "#SearchFormShowBottom, .shprc,.SearchCancelBottom" ).click(function() {
			$( "#SearchFormAreaBottom" ).slideToggle( "slow" );
				$( ".advance-search-bottom" ).slideToggle("slow" );
				 $('html,body').animate({
						scrollTop: $("#JobsSearchFormBottom").offset().top},
						'slow');
		});

		$( "#SearchFormHideBottom, .shprc" ).click(function() {
			$( "#SearchFormAreaBottom" ).slideToggle( "slow" );	
			if(showSearch==0){
				$( ".advance-search-bottom" ).slideToggle("slow" );
			}else{
				$( ".advance-search-bottom" ).slideDown();
			}
		});
$('.job_name').autocomplete({
		source: function( request, response ) {
  		$.ajax({
  			url : '<?php echo site_url('jobs/autocomplete');?>',
  			dataType: "json",
  			method: 'post',
			data: {
			   job_name: request.term,
			},
			 success: function( data ) {
				 response( $.map( data, function( item ) {
							return {
						label: item.Name  ,
						value: item.Name ,
						data : item
					}
				}));
			}
  		});
  	},
  	autoFocus: true, 
  	minLength: 0,
  	select: function( event, ui ) {	
			$('.job_no').val(ui.item.data.JobNumber);	
	}		      	
  });
  
$('.job_no').autocomplete({
		source: function( request, response ) {
  		$.ajax({
  			url : '<?php echo site_url('jobs/autocomplete');?>',
  			dataType: "json",
  			method: 'post',
			data: {
			   job_no: request.term,
			},
			 success: function( data ) {
				 response( $.map( data, function( item ) {
					return {
						label: item.JobNumber  ,
						value: item.JobNumber ,
						data : item
					}
				}));
			}
  		});
  	},
  	autoFocus: true, 
  	minLength: 0,
  	select: function( event, ui ) {	
		$('.job_name').val(ui.item.data.Name);		
	}	
  });
$('.client_first_name').autocomplete({
		source: function( request, response ) {
  		$.ajax({
  			url : '<?php echo site_url('jobs/auto_complete_client');?>',
  			dataType: "json",
  			method: 'post',
			data: {
			   client_first_name: request.term,
			},
			 success: function( data ) {
				 response( $.map( data, function( item ) {
					return {
						label: item.Name  ,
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
		/*$('.job_client').val(ui.item.data.Name);	
		$('.client').val(ui.item.data.ClientID);	*/
		$('.client_last_name').val(ui.item.data.LastName);
		var item = ui.item.data( "item.autocomplete" );
					$(".client_first_name").focus();	
	}	
  });
  
$('.client_last_name').autocomplete({
		source: function( request, response ) {
  		$.ajax({
  			url : '<?php echo site_url('jobs/auto_complete_client');?>',
  			dataType: "json",
  			method: 'post',
			data: {
			   client_last_name: request.term,
			},
			 success: function( data ) {
				 response( $.map( data, function( item ) {					
				 return {
						label: item.LastName + ' '+item.FirstName  ,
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
		/*$('.job_client').val(ui.item.data.Name);
		$('.client').val(ui.item.data.ClientID);	*/
		$('.client_first_name').val(ui.item.data.FirstName);
		var item = ui.item.data( "item.autocomplete" );
					$(".client_last_name").focus();	
	}
  });
<!--Quick Search Client Namr and Job# --> 
$('.job_client').autocomplete({
		source: function( request, response ) {
  		$.ajax({
  			url : '<?php echo site_url('jobs/auto_complete_client');?>',
  			dataType: "json",
  			method: 'post',
			data: {
			   job_client: request.term,
			},
			 success: function( data ) {
				 response( $.map( data, function( item ) {
					return {
						label: item.Name  ,
						value: item.Name ,
						data : item
					}
				}));
			}
  		});
  	},
 	autoFocus: true, 
  	minLength: 0,
  	select: function( event, ui ) {	
		$('.job_client').val(ui.item.data.Name);	
		$('.client').val(ui.item.data.ClientID);		
	},
	create: function () {
            $(this).autocomplete(".client", '');
        },
	change: function (event, ui) {
         if (ui.item === null) {              
              $('#client').val('');
         }
       }	
  });
  
$('.job_number').autocomplete({
		source: function( request, response ) {
  		$.ajax({
  			url : '<?php echo site_url('jobs/autocomplete');?>',
  			dataType: "json",
  			method: 'post',
			data: {
			   job_no: request.term,
			},
			 success: function( data ) {
				 response( $.map( data, function( item ) {
					return {
						label: item.JobNumber  ,
						value: item.JobNumber ,
						data : item
					}
				}));
			}
  		});
  	},
  	autoFocus: true, 
  	minLength: 0,
  	select: function( event, ui ) {	
		//$('.job_name').val(ui.item.data.Name);		
	}	
  });
<!--End Quick Search Client Namr and Job#-->  
 });
});	
function deleteJob() {
		if (confirm("Are you sure you want to delete this job?")) {
		return true;
		}
		return false;
	}

	function changeJobStatus(status_id, job_id){
		jQuery(document).ajaxStart(function () {
   		//show ajax indicator
		ajaxindicatorstart('loading data.. please wait..');
  }).ajaxStop(function () {
		//hide ajax indicator
		ajaxindicatorstop();
  });	

		if (confirm("Are you sure you want to change the  job status this job?")) {
			$.ajax({
			type: "POST",
			url:  "<?php echo site_url('jobs/updatejobstatus');?>",
			data: {status_id : status_id,job_id:job_id},				
			success: function(resp){

			}
		});
		}	
	}
	
	 function jobSalePersonList(jobID){  
   
    $.ajax({   
      type: "POST",   
      url:  "<?php echo site_url('jobs/jobSalePersonList');?>",   
      data: {jobID : jobID},  
      success: function(resp){   
        $('#myModal_1').html(resp).modal();   
        $('.modal-dialog').css('width', '70%');   
      }   
    });   
   }
   
   function jobpaymentList(JobBaseEntityID,JobPreset,JobNumber,JobBaseId){  

jQuery(document).ajaxStart(function () {
   		//show ajax indicator
		ajaxindicatorstart('loading data.. please wait..');
  }).ajaxStop(function () {
		//hide ajax indicator
		ajaxindicatorstop();
  });	

		$.ajax({
      type: "POST",
      url:  "<?php echo site_url('jobs/paymentlist');?>",
      data: {JobBaseEntityID : JobBaseEntityID,JobPreset:JobPreset,JobNumber:JobNumber,JobBaseId:JobBaseId},  

      success: function(resp){
        $('#myModal_1').html(resp).modal();
       // $('.modal-dialog').css('width', '70%');
      }
    });
   }
	</script>

<div id="vendorpage">
  <div class="maintopbg jobbg1">
    <div class="container text-center">
      <div class="page-name-display">
        <h2>Leads <strong>Management</strong></h2>
      </div>
      <div class="text-left page-name-btns">
        <input type="button" name="SearchFormShow" id="SearchFormShow" value="Advanced Search" class="btn redbtn btn-action">
      </div>
      <div class="clear invis"></div>
    </div>
  </div>
  <div class="custom-change-width">
    <div class="add_deletepaging row col-md-100 postnRelatve">
      <?php include 'searchjobform.php';?>
    </div>
  </div>
  <div class="container text-center">
    <div class="adminOuter">
      <?php if($this->session->flashdata('message')){ ?>
      <div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div>
      <?php } ?>
      <?php include 'quicksearch.php';?>
      <div class="col-md-100 text-right top-margin">
        <?php if(check_privileges('Add-Job')==true){ 
			if($user_role_id == USER_ROLE_FREE_USER && $totalcount >= FREE_USER_ADD_LIMIT ){ ?>
        <a id="row_modal_1" href="#" onclick="ShowFreeUserLimitMessage('Job')" class="btn greenbtn smallbtn btn-action" data-id="Add" data-toggle="modal" data-target="#myModal_Add">Add Leads</a>
        <?php }else{ ?>
        <a href="<?php echo site_url('client/client_option?action=addjob');?>" class="btn greenbtn smallbtn btn-action">Add Leads</a>
        <?php } } ?>
      </div>
      <div class="col-md-100 top-margin">
        <div class="col-md-10 col-sm-100 col-xs-100" style="text-align:left"><?php echo $paginglinks;?></div>
        <div class="col-md-65 col-sm-100" style="text-align:left">
          <div class="aplhaAbhtsSort">
            <?php 
					foreach (range('A', 'Z') as $char) { 
						$seletedAlphaclass = 'Alpha';
						if($this->input->get('keyword')==$char){
							$seletedAlphaclass ="Alphaactive";
						}
				?>
            <a href="<?php echo site_url('jobs'.$SearchPaging."&keyword=".$char);?>" class="<?php echo $seletedAlphaclass;?>"> <?php echo $char;?></a>
            <?php };?>
          </div>
        </div>
        <div class="col-md-10 col-sm-50 col-xs-40 text-left"> </div>
        <div class="col-md-15 col-sm-50 col-xs-60" style="text-align:right"> <?php echo "Displaying $paging_result_start - $paging_result_end of $paging_result_total";?> </div>
      </div>
      <div class="clear invis">&nbsp;</div>
      <div class="col-md-100 top-margin">
        <div class="table-responsive">
          <table class="table zredstyle nomar table-bordered table-striped font-table mobiletable" id="vendorpagetop">
            <thead>
              <tr class="txtalighright">
                <th>View</th>
                <th style="min-width:100px;"><a  class="jc_black_link" href="<?php echo site_url('jobs/index'.$SearchPaging.'&sortfield=job&sortorder='.$sortOrderJob);?>" title="Click to Sort By Job" > Job#
                  <?php if($sortOrderJob=='asc' && $showCursor=='on') { ?>
                  <i class="fa fa-sort-asc text-right"></i>
                  <?php } elseif($sortOrderJob=='desc' && $showCursor=='on')  { ?>
                  <i class="fa fa-caret-up"></i>
                  <?php } else {} ?>
                  </a></th>
                <!--<th  style="min-width:70px;"><a  class="jc_black_link" href="<?php /* echo site_url('jobs/index'.$SearchPaging.'&sortfield=claim&sortorder='.$sortOrderClaim);?>" title="Click to Sort By Claim" > Claim  <?php if($sortOrderClaim=='asc' && $showCursorClaim=='on') { ?><i class="fa fa-sort-asc text-right"></i><?php } elseif($sortOrderClaim=='desc' && $showCursorClaim=='on')  { ?><i class="fa fa-caret-up"></i> <?php } else {} */ ?> </th>-->
                <th style="min-width:100px;"><a  class="jc_black_link" href="<?php echo site_url('jobs/index'.$SearchPaging.'&sortfield=client&sortorder='.$sortOrderClient);?>" title="Click to Sort By Client" > Client Name
                  <?php if($sortOrderClient=='asc' && $showCursorClient=='on') { ?>
                  <i class="fa fa-sort-asc text-right"></i>
                  <?php } elseif($sortOrderClient=='desc' && $showCursorClient=='on')  { ?>
                  <i class="fa fa-caret-up"></i>
                  <?php } else {} ?>
                  </a> </th>
                <th style="min-width:160px;"><a  class="jc_black_link" href="<?php echo site_url('jobs/index'.$SearchPaging.'&sortfield=salesperson&sortorder='.$sortOrderSalePerson);?>" title="Click to Sort By Sales Person" > Sales Person
                  <?php if($sortOrderSalePerson=='asc' && $showCursorSalePerson=='on') { ?>
                  <i class="fa fa-sort-asc text-right"></i>
                  <?php } elseif($sortOrderSalePerson=='desc' && $showCursorSalePerson=='on')  { ?>
                  <i class="fa fa-caret-up"></i>
                  <?php } else {} ?>
                  </a> </th>
                <th style="min-width:100px; text-align:right;"><a  class="jc_black_link" href="<?php echo site_url('jobs/index'.$SearchPaging.'&sortfield=amount&sortorder='.$sortOrderAmount);?>" title="Click to Sort By Contract Amount" > Contract $
                  <?php if($sortOrderAmount=='asc' && $showCursorAmount=='on') { ?>
                  <i class="fa fa-sort-asc text-right"></i>
                  <?php } elseif($sortOrderAmount=='desc' && $showCursorAmount=='on')  { ?>
                  <i class="fa fa-caret-up"></i>
                  <?php } else {} ?>
                  </a> </th>
                <th style="text-align:right;">Paid</th>
                <th style="min-width:130px;">Job Status</th>
                <th style="min-width:80px;"><a class="jc_black_link" href="<?php echo site_url('jobs/index'.$SearchPaging.'&sortfield=notes&sortorder='.$sortOrderNote);?>" title="Click to Sort By Note" > Notes
                  <?php if($sortOrderNote=='asc' && $showCursorNote=='on') { ?>
                  <i class="fa fa-sort-asc text-right"></i>
                  <?php } elseif($sortOrderNote=='desc' && $showCursorNote=='on')  { ?>
                  <i class="fa fa-caret-up"></i>
                  <?php } else {} ?>
                  </a> </th>
                <th style="min-width:130px;">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php 

			//pr($JobRecords);die;
		if(check_privileges('jobs')==true){
			if(isset($JobRecords) && $JobRecords!="") {
				foreach($JobRecords as $record){ ?>
              <tr >
                <td scope="row" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><?php if(check_privileges('view-job-page')==true){ ?>
                  <a href="<?php  echo site_url('view-job/'.$record['JobBaseID']);?>" class="table_ico fa fa-search green_ico" title="View Lead"></a>
                  <?php }else { echo "";} ?>
                  <div class="clear"></div></td >
                <td class="text-success" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" href="<?php  echo site_url('view-job/'.$record['JobBaseID']);?>"><?php echo $record['JobPreset']."-".$record['JobNumber'];?></a></td>
                <td class="text-success" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" href="<?php  echo site_url('view-client/'.$record['ClientID']);?>"> <?php echo $record['ClientName'];?></a></td>
                <td class="text-success" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a href="<?php  echo site_url('view-people/'.$record['SalePersonID']);?>" data-toggle="tooltip" title="<?php echo $record['AssignedSalePersonName'];?>"><?php echo $record['SalePersonName'];?></a>
                  <?php 
				if($record['SalesPersonCount']>1) {
				?>
                  <a href="javascript:void(0)" onclick="jobSalePersonList('<?php echo $record['JoBID'];?>')">(<?php echo $record['SalesPersonCount'];?>) </a>
                  <?php } ?></td>
                <td class="text-success" style="text-align: right;" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" href="<?php  echo site_url('view-job/'.$record['JobBaseID']);?>"> $<?php echo $record['ContractAmount'];?></a></td>
                <td class="text-success" style="text-align: right;" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" href="<?php  echo site_url('view-job/'.$record['JobBaseID']);?>">$
                  <?php  if($record['ClientPayment']) {echo $record['ClientPayment']; } else { echo '0.00';}?>
                  </a></td>
                <td class="text-success" ><?php if(check_privileges('job-list-job-status')==true){ ?>
                  <select class="form-control" name="JobStatus_ID" id="JobStatus_ID" onchange="changeJobStatus(this.value,'<?php echo $record['JoBID']?>')">
                    <?php      foreach($JobStatus as $status) { 
				$selectedJobStatus = '';        if( $record['JobStatus_ID']==$status['JobStatusID']) {$selectedJobStatus = 'selected="selected"';   }   ?>
                    <option value="<?php echo $status['JobStatusID'];?>" <?php echo $selectedJobStatus;?>><?php echo $status['JobStatusName'];?> </option>
                    <?php } ?>
                  </select>
                  <?php } else {
					  foreach($JobStatus as $status) { 
						$selectedJobStatus = '';   
						if( $record['JobStatus_ID']==$status['JobStatusID']) {
							echo $status['JobStatusName'];
						}				
					  }
				  } ?></td>
                <td class="text-success" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" href="<?php  echo site_url('view-job/'.$record['JobBaseID']);?>" data-toggle="tooltip" title="<?php echo $record['Note'];?>">
                  <?php   if(strlen($record['Note'])>50){
				echo substr($record['Note'],0,50)."...";
			  }else {
				   echo $record['Note'];
			  } ?>
                  </a></td>
                <td class="text-success" style="text-align:right;" ><?php if(check_privileges('edit-job')==true){ ?>
                  <a title='Edit Job' class="editAction fa fa-edit table_ico yellow_ico" href="<?php echo site_url('edit-job/'.$record['JobBaseID']);?>" > </a>
                  <?php } ?>
                  <?php if(check_privileges('delete-job')==true){ ?>
                  <a title='Delete Lead' class="deleteAction fa fa-close table_ico red_ico" href="javascript:void(0)" onclick="jobpaymentList('<?php echo $record['EntityID'];?>','<?php echo $record['JobPreset'];?>','<?php echo $record['JobNumber'];?>','<?php echo $record['JobBaseID'];?>')" > </a>
                  <?php } ?>
                  <?php if(check_privileges('Add-Job')==true){ ?>
                  <a title='Add Lead' class="fa fa-plus table_ico black_ico" href="<?php echo site_url('client/addjob?client='.$record['ClientID']);?>" >
                  <?php } ?>
                  </a>
                  <div class="clear"></div></td>
              </tr>
              <?php } }else { ?>
              <tr class="no_data_found">
                <td class="text-success" colspan="9" align="center" style="text-align:center">No Records found in database </td>
              </tr>
              <?php } ?>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
      <div class="col-md-100 top-margin">
        <div class="col-md-10 col-sm-100 col-xs-100" style="text-align:left"><?php echo $paginglinks;?></div>
        <div class="col-md-65 col-sm-100" style="text-align:left">
          <div class="aplhaAbhtsSort">
            <?php 
	foreach (range('A', 'Z') as $char) { 
	$seletedAlphaclass = 'Alpha';
			if($this->input->get('keyword')==$char){
				$seletedAlphaclass ="Alphaactive";
			}
	?>
            <a href="<?php echo site_url('leads/index'.$SearchPaging."&keyword=".$char);?>" class="<?php echo $seletedAlphaclass;?>"><?php echo $char;?></a>
            <?php };?>
          </div>
        </div>
        <div class="col-md-10 col-sm-50 col-xs-40 text-left"> </div>
        <div class="col-md-15 col-sm-50 col-xs-60" style="text-align:right"><?php echo "Displaying $paging_result_start - $paging_result_end of $paging_result_total";?></div>
      </div>
      <div class="col-md-100 text-right top-margin">
        <?php if(check_privileges('Add-Job')==true){ 
			if($user_role_id == USER_ROLE_FREE_USER && $totalcount >= FREE_USER_ADD_LIMIT ){ ?>
        <a id="row_modal_1" href="#" onclick="ShowFreeUserLimitMessage('Job')" class="btn greenbtn smallbtn btn-action" data-id="Add" data-toggle="modal" data-target="#myModal_Add">Add Leads</a>
        <?php }else{ ?>
        <a href="<?php echo site_url('client/client_option?action=addjob');?>" class="btn greenbtn smallbtn btn-action">Add Leads</a>
        <?php } } ?>
      </div>
      <div class="col-md-100 top-margin">&nbsp;</div>
      <?php include 'quicksearch.php';?>
      <div class="add_deletepaging  actionCstm postnRelatve martop">
        <div class="col-md-28 advance-search text-center">
          <input type="button" name="SearchFormShowBottom" id="SearchFormShowBottom" value="Advanced Search" class="btn redbtn smallbtn btn-action">
          <?php if(check_privileges('Add-Job')==true){ ?>
          <a href="<?php echo site_url('client/client_option?action=addjob');?>" class="btn greenbtn smallbtn btn-action">Add Leads</a>
          <?php } ?>
        </div>
        <?php include 'searchjobformbottom.php';?>
      </div>
    </div>
  </div>
  <script type="text/javascript">

	    $('.jobaction').on('change', function() {
			  var action = this.value ;
			  var count = $(".jobcheckbox:checked").length;
			  if(action!='' && count >0 ){
			  		if(count > 1){
					 	alert('You may perform action only one record at a time');
					}else{
						var jobid = $( ".jobcheckbox:checked").val();
						if(action=='edit'){
							location.href="<?php echo site_url('edit-job');?>/"+jobid;
						}else if(action=='delete'){
							if (confirm("Are you sure you want to delete this job?")) {
								location.href="<?php echo site_url('jobs/delete');?>/"+jobid;

							}
							return false;
						}else{
							location.href="<?php echo site_url('add-scenario');?>/"+jobid;

						}
					}
			 }else{
			 	alert('Please chose any one action and checked one checkbox');
			 }
		});

	function ajaxindicatorstart(text)
	{
	if(jQuery('body').find('#resultLoading').attr('id') != 'resultLoading'){
		jQuery('body').append('<div id="resultLoading" style="display:none"><div><img src="<?php echo SITE_THEME;?>default/assets/img/ajax-loader.gif"><div>'+text+'</div></div><div class="bg"></div></div>');

		}



		jQuery('#resultLoading').css({
			'width':'100%',
			'height':'100%',
			'position':'fixed',
			'z-index':'10000000',
			'top':'0',
			'left':'0',
			'right':'0',
			'bottom':'0',
			'margin':'auto'

		});			



		jQuery('#resultLoading .bg').css({
			'background':'#000000',
			'opacity':'0.7',
			'width':'100%',
			'height':'100%',
			'position':'absolute',
			'top':'0'

		});		



		jQuery('#resultLoading>div:first').css({
			'width': '250px',
			'height':'75px',
			'text-align': 'center',
			'position': 'fixed',
			'top':'0',
			'left':'0',
			'right':'0',
			'bottom':'0',
			'margin':'auto',
			'font-size':'16px',
			'z-index':'10',
			'color':'#ffffff'
		});
	    jQuery('#resultLoading .bg').height('100%');
        jQuery('#resultLoading').fadeIn(300);
	    jQuery('body').css('cursor', 'wait');

	}

	function ajaxindicatorstop(){
	    jQuery('#resultLoading .bg').height('100%');
        jQuery('#resultLoading').fadeOut(300);
	    jQuery('body').css('cursor', 'default');

	}

	$(document).ready(function(){
    $("#show_lead_form").on("change", "input:checkbox", function(){
        $("#show_lead_form").submit();
    });
	  $('[data-toggle="tooltip"]').tooltip(); 

});

  	

    </script>
  <div class="modal fade" id="myModal_1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
</div>
