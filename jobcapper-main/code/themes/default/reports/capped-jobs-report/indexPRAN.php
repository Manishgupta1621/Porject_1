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
		$( "#start_date" ).datepicker( "option", "dateFormat", "mm/dd/y" );
		$("#end_date").datepicker();
		$( "#end_date" ).datepicker( "option", "dateFormat", "mm/dd/y" );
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

<div class="ztitlesep bgblue col-md-23"><h2>Capped Job Reports</h2>

<input type="button" name="SearchFormShow" id="SearchFormShow" value="Advanced Search" class="btn redbtn btn-action">



</div>

<div class="clear invis"></div>

</div>	



		<div class="custom-change-width">	

		 <div class="add_deletepaging row col-md-100 postnRelatve">



		<?php include 'searchjobform.php';?>

    </div>

        </div>

        <div class="container text-center">



	<div class="adminOuter">



		<?php if($this->session->flashdata('message')){ ?><div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div><?php } ?>



			<?php include 'quicksearch.php';?>

<div class="clear invis">&nbsp;</div>
		<div class="col-md-100">	
		<div class="table-responsive">	



	    	<table class="table zredstyle nomar table-bordered table-striped font-table" id="vendorpagetop">
	      	<thead>

	        <tr class="txtalighright">
				<th style="min-width:100px;">Status</th>
			  		  
				<th style="min-width:100px;"><a  class="jc_black_link" href="<?php echo site_url('reports/capped'.$SearchPaging.'&sortfield=job&sortorder='.$sortOrderJob);?>" title="Click to Sort By Job" > Job# <?php if($sortOrderJob=='asc' && $showCursor=='on') { ?><i class="fa fa-sort-asc text-right"></i><?php } elseif($sortOrderJob=='desc' && $showCursor=='on')  { ?><i class="fa fa-caret-up"></i> <?php } else {} ?></a></th>
			
			  <th style="min-width:100px;"><a  class="jc_black_link" href="<?php echo site_url('reports/capped'.$SearchPaging.'&sortfield=client&sortorder='.$sortOrderClient);?>" title="Click to Sort By Client" > Client Name  <?php if($sortOrderClient=='asc' && $showCursorClient=='on') { ?><i class="fa fa-sort-asc text-right"></i><?php } elseif($sortOrderClient=='desc' && $showCursorClient=='on')  { ?><i class="fa fa-caret-up"></i> <?php } else {} ?>  </th>
			    <th style="min-width:160px;"><a  class="jc_black_link" href="<?php echo site_url('reports/capped'.$SearchPaging.'&sortfield=salesperson&sortorder='.$sortOrderSalePerson);?>" title="Click to Sort By Sales Person" > Sales Person		  <?php if($sortOrderSalePerson=='asc' && $showCursorSalePerson=='on') { ?><i class="fa fa-sort-asc text-right"></i><?php } elseif($sortOrderSalePerson=='desc' && $showCursorSalePerson=='on')  { ?><i class="fa fa-caret-up"></i> <?php } else {} ?> </th>
			  <th style="min-width:100px;"><a  class="jc_black_link" href="<?php echo site_url('reports/capped'.$SearchPaging.'&sortfield=amount&sortorder='.$sortOrderAmount);?>" title="Click to Sort By Contract Amount" > Contract $<?php if($sortOrderAmount=='asc' && $showCursorAmount=='on') { ?><i class="fa fa-sort-asc text-right"></i><?php } elseif($sortOrderAmount=='desc' && $showCursorAmount=='on')  { ?><i class="fa fa-caret-up"></i> <?php } else {} ?> </th>
			  <th>Paid</th>
			  <th style="min-width:130px;">Outstanding</th>
			   <th style="min-width:130px;">Job Costs</th>
			   <th style="min-width:130px;">Assets</th>
			
			  </tr>

	      </thead>

	      <tbody> 

			<?php 

			//pr($JobRecords);die;
		if(check_privileges('reports')==true){
			if(isset($cappedReports) && $cappedReports!="") {
				foreach($cappedReports as $record){
				?>
				<tr >   
				 <td class="text-success" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" href="<?php  echo site_url('view-job/'.$record['JobBaseID']);?>"><?php echo $record['JobStatusName'];?></a></td>
				  <td class="text-success" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" href="<?php  echo site_url('view-job/'.$record['JobBaseID']);?>"><?php echo $record['JobPreset']."-".$record['JobNumber'];?></a></td>
					
					 <td class="text-success" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" href="<?php  echo site_url('view-client/'.$record['ClientID']);?>"> <?php echo $record['ClientName'];?></a></td>					   
					<td class="text-success" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"> <a href="<?php  echo site_url('view-people/'.$record['SalePersonID']);?>"><?php echo $record['SalePersonName'];?></a>
				
				<?php 
				if($record['SalesPersonCount']>1) {
				?>
				<a href="javascript:void(0)" onclick="jobSalePersonList('<?php echo $record['JoBID'];?>')">(<?php echo $record['SalesPersonCount'];?>) </a>
				<?php } ?>
				</td>
					 <td class="text-success" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" href="<?php  echo site_url('view-job/'.$record['JobBaseID']);?>">$<?php echo number_format($record['ContractAmount'],2);?></a></td>
					
							 <td class="text-success" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" href="<?php  echo site_url('view-job/'.$record['JobBaseID']);?>">$<?php echo number_format($record['ClientPayment'],2);?></a></td>
							  <td class="text-success" onclick="selectRow('<?php echo $record['JobBaseID'] ?>')"><a class="nocolor" href="<?php  echo site_url('view-job/'.$record['JobBaseID']);?>">$<?php echo number_format($record['Outstanding'],2);?></a></td>
		
					<td class="text-success" > </td>
					<td class="text-success" > </td>
	         
	        </tr>
			<?php } ?>
			
	
			
				<tr  style="border-top:1px solid">   
					<td class="text-success" ><hr/></td>
					<td class="text-success" ></td>

					<td class="text-success" ></td>				   
					<td class="text-success" ></td> 
					<td class="text-success" ><strong>$<?php echo  number_format($totalContractAmount,2);?></strong></td>
					<td class="text-success" ><strong>$<?php echo  number_format($totalClientAmount,2);?></strong></td>
					<td class="text-success" ><strong>$<?php echo  number_format($totalOutstandingAmount,2);?></strong></td>
					<td class="text-success" > </td>
					<td class="text-success" > </td>

				</tr>

			<?php }else { ?>
				<tr>
	          <td    class="text-success" colspan="9" align="center" style="text-align:center">No Records found in database </td>
	        </tr>
			<?php } ?>
	        
		<?php } ?>
	      </tbody>
	    </table>
		 </div>
		</div>
		 <div class="col-md-100">&nbsp;</div>
		 <div class="add_deletepaging  actionCstm postnRelatve martop">
	<div class="col-md-20 advance-search"><input type="button" name="SearchFormShowBottom" id="SearchFormShowBottom" value="Advanced Search" class="btn redbtn smallbtn btn-action">
    </div>
	
	<div class="col-md-40  margin-bottom-11 "><?php echo $paginglinks;?></div>
	<div class="col-md-40 text-right margin-bottom-11 ">
	
	<?php echo "Displaying $paging_result_start - $paging_result_end of $paging_result_total";?>
	</div>
	
	<?php include 'searchjobformbottom.php';?>
	</div>
    </div>
    </div>
	<div class="modal fade" id="myModal_1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>