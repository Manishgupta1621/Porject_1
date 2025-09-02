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
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>
<script type="text/javascript">	
	$(document).ready(function() {

// Datepicker Popups calender to Choose date.
	$(function() {		$("#start_date").datepicker();
		$( "#start_date" ).datepicker( "option", "dateFormat", ($this->config->item('sitedate'), strtotime(trim(str_replace('-', '/'), '/'))) );
		$("#end_date").datepicker();
		$( "#end_date" ).datepicker( "option", "dateFormat", ($this->config->item('sitedate'), strtotime(trim(str_replace('-', '/'), '/'))) );
		   $(".curMask").maskMoney({thousands:'', decimal:'.', allowZero:true, prefix: ' $'});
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
	</script>

<div id="vendorpage">
  <div class="maintopbg jobbg1">
    <div class="container text-center">
      <div class="page-name-display">
        <h2>Equity <strong>Reports</strong></h2>
      </div>
      <div class="text-left page-name-btns">
        <input type="button" name="SearchFormShow" id="SearchFormShow" value="Advanced Search" class="btn redbtn btn-action">
      </div>
      <div class="clear invis"></div>
    </div>
  </div>
  <div class="custom-change-width">
    <div class="add_deletepaging col-md-100 postnRelatve">
      <?php include 'searchjobform.php';?>
    </div>
  </div>
  <div class="container text-center">
    <div class="adminOuter">
      <?php if($this->session->flashdata('message')){ ?>
      <div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div>
      <?php } ?>
      <?php include 'quicksearch.php';?>
      <div class="clear invis">&nbsp;</div>
      <div class="col-md-100">
        <div class="table-responsive">
          <div class="mobile_only_table mobile_accordian">
            <div class="table_head_parent">
              <div class="table_row txtalighright">
                <div class="table_head"><a class="jc_black_link" href="<?php echo site_url('reports/equity'.$SearchPaging.'&sortfield=job_status&sortorder='.$sortOrderJobStatus);?>" title="Click to Sort By Job Status" > Status
                  <?php if($sortOrderJobStatus=='asc' && $showCursorJobStatus=='on') { ?>
                  <i class="fa fa-sort-asc text-right"></i>
                  <?php } elseif($sortOrderJobStatus=='desc' && $showCursorJobStatus=='on')  { ?>
                  <i class="fa fa-caret-up"></i>
                  <?php } else {} ?>
                  </a></div>
                <div class="table_head"><a  class="jc_black_link" href="<?php echo site_url('reports/equity'.$SearchPaging.'&sortfield=job&sortorder='.$sortOrderJob);?>" title="Click to Sort By Job" > Job#
                  <?php if($sortOrderJob=='asc' && $showCursor=='on') { ?>
                  <i class="fa fa-sort-asc text-right"></i>
                  <?php } elseif($sortOrderJob=='desc' && $showCursor=='on')  { ?>
                  <i class="fa fa-caret-up"></i>
                  <?php } else {} ?>
                  </a></div>
                <div class="table_head"><a  class="jc_black_link" href="<?php echo site_url('reports/equity'.$SearchPaging.'&sortfield=client&sortorder='.$sortOrderClient);?>" title="Click to Sort By Client" > Client Name
                  <?php if($sortOrderClient=='asc' && $showCursorClient=='on') { ?>
                  <i class="fa fa-sort-asc text-right"></i>
                  <?php } elseif($sortOrderClient=='desc' && $showCursorClient=='on')  { ?>
                  <i class="fa fa-caret-up"></i>
                  <?php } else {} ?>
                  </a> </div>
                <div class="table_head"><a  class="jc_black_link" href="<?php echo site_url('reports/equity'.$SearchPaging.'&sortfield=salesperson&sortorder='.$sortOrderSalePerson);?>" title="Click to Sort By Sales Person" > Sales Person
                  <?php if($sortOrderSalePerson=='asc' && $showCursorSalePerson=='on') { ?>
                  <i class="fa fa-sort-asc text-right"></i>
                  <?php } elseif($sortOrderSalePerson=='desc' && $showCursorSalePerson=='on')  { ?>
                  <i class="fa fa-caret-up"></i>
                  <?php } else {} ?>
                  </a> </div>
                <div class="table_head"><a  class="jc_black_link" href="<?php echo site_url('reports/equity'.$SearchPaging.'&sortfield=amount&sortorder='.$sortOrderAmount);?>" title="Click to Sort By Contract Amount" > Contract $
                  <?php if($sortOrderAmount=='asc' && $showCursorAmount=='on') { ?>
                  <i class="fa fa-sort-asc text-right"></i>
                  <?php } elseif($sortOrderAmount=='desc' && $showCursorAmount=='on')  { ?>
                  <i class="fa fa-caret-up"></i>
                  <?php } else {} ?>
                  </a> </div>
                <div class="table_head">Paid</div>
                <div class="table_head">Outstanding</div>
                <div class="table_head">Job Costs</div>
                <div class="table_head">Assets</div>
              </div>
            </div>
            <div class="table_data_parent">
              <div class="accordion">
                <?php 

			//pr($JobRecords);die;
		if(check_privileges('reports')==true){
			if(isset($equityReports) && $equityReports!="") {
				foreach($equityReports as $record){
				?>
                <h3><i><?php echo $record['JobPreset']."-".$record['JobNumber'];?></i><span><?php echo $record['JobStatusName'];?></span></h3>
                <div class="table_row">
                  <div class="table_data text-success" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" href="<?php  echo site_url('view-job/'.$record['JobBaseID']);?>"><?php echo $record['JobStatusName'];?></a></div>
                  <div class="table_data text-success" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" href="<?php  echo site_url('view-job/'.$record['JobBaseID']);?>"><?php echo $record['JobPreset']."-".$record['JobNumber'];?></a></div>
                  <div class="table_data text-success" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" href="<?php  echo site_url('view-client/'.$record['ClientID']);?>"> <?php echo $record['ClientName'];?></a></div>
                  <div class="table_data text-success" <?php /*onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"*/?>>
                    <?php /*
					<a href="<?php  echo site_url('view-people/'.$record['SalePersonID']);?>"><?php echo $record['SalePersonName'];?></a>
				
				<?php 
				if($record['SalesPersonCount']>1) {
				?>
				<a href="javascript:void(0)" onclick="jobSalePersonList('<?php echo $record['JoBID'];?>')">(<?php echo $record['SalesPersonCount'];?>) </a>
				<?php } */?>
                  </div>
                  <div class="table_data text-success" style="text-align:right" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" href="<?php  echo site_url('view-job/'.$record['JobBaseID']);?>">$<?php echo number_format($record['ContractAmount'],2);?></a></div>
                  <div class="table_data text-success"  style="text-align:right" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" href="<?php  echo site_url('view-job/'.$record['JobBaseID']);?>">$<?php echo number_format($record['ClientPayments'],2);?></a></div>
                  <div class="table_data text-success"  style="text-align:right" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" href="<?php  echo site_url('view-job/'.$record['JobBaseID']);?>">$<?php echo number_format($record['Outstanding'],2);?></a></div>
                  <div class="table_data text-success" ></div>
                  <div class="table_data text-success" ></div>
                </div>
                <?php } ?>
              </div>
              <div class="table_row opened_row">
                <div class="table_data text-success"></div>
                <div class="table_data text-success"></div>
                <div class="table_data text-success"></div>
                <div class="table_data text-success"></div>
                <div class="table_data text-success text-right"><strong>$<?php echo  number_format($totalContractAmount,2);?></strong></div>
                <div class="table_data text-success text-right"><strong>$<?php echo  number_format($totalClientAmount,2);?></strong></div>
                <div class="table_data text-success text-right"><strong>$<?php echo  number_format($totalOutstandingAmount,2);?></strong></div>
                <div class="table_data text-success"></div>
                <div class="table_data text-success"></div>
              </div>
              <?php }else { ?>
              <h3>No data found</h3>
              <div class="no_data_found table_row">
                <div class="text-success table_data text-center">No Records found in database </div>
              </div>
              <?php } ?>
              <?php } ?>
            </div>
          </div>
          <table class="table zredstyle nomar table-bordered table-striped font-table mobiletable desktop_table" id="vendorpagetop">
            <thead>
              <tr class="txtalighright">
                <th style="min-width:100px;"><a  class="jc_black_link" href="<?php echo site_url('reports/equity'.$SearchPaging.'&sortfield=job_status&sortorder='.$sortOrderJobStatus);?>" title="Click to Sort By Job Status" > Status
                  <?php if($sortOrderJobStatus=='asc' && $showCursorJobStatus=='on') { ?>
                  <i class="fa fa-sort-asc text-right"></i>
                  <?php } elseif($sortOrderJobStatus=='desc' && $showCursorJobStatus=='on')  { ?>
                  <i class="fa fa-caret-up"></i>
                  <?php } else {} ?>
                  </a></th>
                <th style="min-width:100px;"><a  class="jc_black_link" href="<?php echo site_url('reports/equity'.$SearchPaging.'&sortfield=job&sortorder='.$sortOrderJob);?>" title="Click to Sort By Job" > Job#
                  <?php if($sortOrderJob=='asc' && $showCursor=='on') { ?>
                  <i class="fa fa-sort-asc text-right"></i>
                  <?php } elseif($sortOrderJob=='desc' && $showCursor=='on')  { ?>
                  <i class="fa fa-caret-up"></i>
                  <?php } else {} ?>
                  </a></th>
                <th style="min-width:100px;"><a  class="jc_black_link" href="<?php echo site_url('reports/equity'.$SearchPaging.'&sortfield=client&sortorder='.$sortOrderClient);?>" title="Click to Sort By Client" > Client Name
                  <?php if($sortOrderClient=='asc' && $showCursorClient=='on') { ?>
                  <i class="fa fa-sort-asc text-right"></i>
                  <?php } elseif($sortOrderClient=='desc' && $showCursorClient=='on')  { ?>
                  <i class="fa fa-caret-up"></i>
                  <?php } else {} ?>
                  </a> </th>
                <th style="min-width:160px;"><a  class="jc_black_link" href="<?php echo site_url('reports/equity'.$SearchPaging.'&sortfield=salesperson&sortorder='.$sortOrderSalePerson);?>" title="Click to Sort By Sales Person" > Sales Person
                  <?php if($sortOrderSalePerson=='asc' && $showCursorSalePerson=='on') { ?>
                  <i class="fa fa-sort-asc text-right"></i>
                  <?php } elseif($sortOrderSalePerson=='desc' && $showCursorSalePerson=='on')  { ?>
                  <i class="fa fa-caret-up"></i>
                  <?php } else {} ?>
                  </a> </th>
                <th style="min-width:100px; text-align:right"><a  class="jc_black_link" href="<?php echo site_url('reports/equity'.$SearchPaging.'&sortfield=amount&sortorder='.$sortOrderAmount);?>" title="Click to Sort By Contract Amount" > Contract $
                  <?php if($sortOrderAmount=='asc' && $showCursorAmount=='on') { ?>
                  <i class="fa fa-sort-asc text-right"></i>
                  <?php } elseif($sortOrderAmount=='desc' && $showCursorAmount=='on')  { ?>
                  <i class="fa fa-caret-up"></i>
                  <?php } else {} ?>
                  </a> </th>
                <th style="text-align:right">Paid</th>
                <th style="min-width:130px; text-align:right">Outstanding</th>
                <th style="min-width:130px;">Job Costs</th>
                <th style="min-width:130px;">Assets</th>
              </tr>
            </thead>
            <tbody>
              <?php 

			//pr($JobRecords);die;
		if(check_privileges('reports')==true){
			if(isset($equityReports) && $equityReports!="") {
				foreach($equityReports as $record){
				?>
              <tr>
                <td class="text-success" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" href="<?php  echo site_url('view-job/'.$record['JobBaseID']);?>"><?php echo $record['JobStatusName'];?></a></td>
                <td class="text-success" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" href="<?php  echo site_url('view-job/'.$record['JobBaseID']);?>"><?php echo $record['JobPreset']."-".$record['JobNumber'];?></a></td>
                <td class="text-success" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" href="<?php  echo site_url('view-client/'.$record['ClientID']);?>"> <?php echo $record['ClientName'];?></a></td>
                <td class="text-success" <?php /*onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"*/?>><?php /*
					<a href="<?php  echo site_url('view-people/'.$record['SalePersonID']);?>"><?php echo $record['SalePersonName'];?></a>
				
				<?php 
				if($record['SalesPersonCount']>1) {
				?>
				<a href="javascript:void(0)" onclick="jobSalePersonList('<?php echo $record['JoBID'];?>')">(<?php echo $record['SalesPersonCount'];?>) </a>
				<?php } */?></td>
                <td class="text-success" style="text-align:right" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" href="<?php  echo site_url('view-job/'.$record['JobBaseID']);?>">$<?php echo number_format($record['ContractAmount'],2);?></a></td>
                <td class="text-success"  style="text-align:right" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" href="<?php  echo site_url('view-job/'.$record['JobBaseID']);?>">$<?php echo number_format($record['ClientPayments'],2);?></a></td>
                <td class="text-success"  style="text-align:right" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" href="<?php  echo site_url('view-job/'.$record['JobBaseID']);?>">$<?php echo number_format($record['Outstanding'],2);?></a></td>
                <td class="text-success" ></td>
                <td class="text-success" ></td>
              </tr>
              <?php } ?>
              <tr>
                <td class="text-success" ><hr/></td>
                <td class="text-success" ></td>
                <td class="text-success" ></td>
                <td class="text-success" ></td>
                <td class="text-success"  style="text-align:right"><strong>$<?php echo  number_format($totalContractAmount,2);?></strong></td>
                <td class="text-success"  style="text-align:right"><strong>$<?php echo  number_format($totalClientAmount,2);?></strong></td>
                <td class="text-success"  style="text-align:right"><strong>$<?php echo  number_format($totalOutstandingAmount,2);?></strong></td>
                <td class="text-success" ></td>
                <td class="text-success" ></td>
              </tr>
              <?php }else { ?>
              <tr class="no_data_found">
                <td class="text-success" colspan="9" align="center" style="text-align:center">No Records found in database </td>
              </tr>
              <?php } ?>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
      <div class="col-md-100">&nbsp;</div>
      <div class="add_deletepaging  actionCstm postnRelatve martop">
        <div class="col-md-50 col-xs-50 col-sm-50 margin-bottom-11 text-left">
          <input type="button" name="SearchFormShowBottom" id="SearchFormShowBottom" value="Advanced Search" class="btn redbtn smallbtn btn-action">
        </div>
        <!--<div class="col-md-40  margin-bottom-11"><?php //echo $paginglinks;?></div>-->
        <div class="col-md-50 col-xs-50 col-sm-50 text-right margin-bottom-11 regular_font"> <?php echo "Displaying $paging_result_start - $paging_result_end of $paging_result_total";?> </div>
        <?php include 'searchjobformbottom.php';?>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="myModal_1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
