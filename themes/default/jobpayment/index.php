<?php
$showSearchForm = 0;
if(isset($_GET['submit']) && $_GET['submit']!=""){
	$showSearchForm = true;}
$showSearchFormBottom = 0;
if(isset($_GET['submitBottom']) && $_GET['submitBottom']!=""){
	$showSearchFormBottom = true;
}
?>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery-1.10.2.js"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.js"></script>
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.css">
<script type="text/javascript">	
	$(document).ready(function() {
		 $('[data-toggle="tooltip"]').tooltip(); 
	$(function() {
		$("#start_date").datepicker();
		$( "#start_date" ).datepicker( "option", "dateFormat", "mm/dd/y" );
		$("#end_date").datepicker();
		$( "#end_date" ).datepicker( "option", "dateFormat", "mm/dd/y" );
		// Bottom Search Box
		
		$("#start_date_bottom").datepicker();
		$( "#start_date_bottom" ).datepicker( "option", "dateFormat", "mm/dd/y" );
		$("#end_date_bottom").datepicker();
		$( "#end_date_bottom" ).datepicker( "option", "dateFormat", "mm/dd/y" );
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
		
		// AutoComplete Job Name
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
					 //alert(item.FirstName)
				 	//var code = item.split("|");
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
  // End Job Name Autocomplete
  
  
  // AutoComplete Reciepent
		$('.reciepent').autocomplete({

		source: function( request, response ) {
  		$.ajax({
  			url : '<?php echo site_url('payments/autocomplete');?>',
  			dataType: "json",
  			method: 'post',
			data: {
			   recipent_name: request.term,
			   
			},
			 success: function( data ) {
				 response( $.map( data, function( item ) {
					 //alert(item.FirstName)
				 	//var code = item.split("|");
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
  // End Reciepent Autocomplete
		
		

		 });

});	

	function deletePayment() {

		if (confirm("Are you sure you want to delete this payment?")) {

		return true;

		}

		return false;

	}

		</script>

<div id="vendorpage">
<div class="maintopbg paymentbg1">	
<div class="ztitlesep bgblue col-md-23"><h2>Payments</h2>
<input type="button" name="SearchFormShow" id="SearchFormShow" value="Advanced Search" class="btn redbtn btn-action">
 <?php 
			 if(check_privileges('Add-Payment')==true){ ?> 
			<a href="<?php echo site_url('add-payment');?>" class="btn blackbtn btn-action btn-mngnno">Add</a>
			 <?php } ?>	
			 </div>
<div class="clear invis"></div>
</div>
	<div class="custom-change-width"> 
	<div class="add_deletepaging row col-md-100 postnRelatve">
		
		 	
			<?php include 'searchpaymentform.php' ; ?>
        </div>
 </div>

		<div class="container text-center"> 

		<div class="table-responsive">

			<div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div>
			 <div class="col-md-90 text-right margin-bottom-11 "> </div>
			 <div class="col-md-10 text-right margin-bottom-11 ">
			<?php echo paginationDropdown();?>
			</div>
    <table class="table zredstyle nomar table-bordered table-striped font-table" id="vendorpagetop">

      <thead>

        <tr class="txtalighright">		
			
		    <th><a class="jc_black_link" href="<?php echo site_url('payments'.$PagingParam.'&sortfield=direction&sortorder='.$sortOrderDirection);?>" title="Click to Sort By Direction" >Direction &nbsp;<?php if($sortOrderDirection=='asc' && $showCursorDirection == 'on') {?><i class="fa fa-sort-asc text-right"></i><?php } elseif($sortOrderDirection=='desc' && $showCursorDirection == 'on') { ?><i class="fa fa-caret-up"></i> <?php }else {} ?></a></th>

		  <th><a class="jc_black_link" href="<?php echo site_url('payments'.$PagingParam.'&sortfield=job&sortorder='.$sortOrderName);?>" title="Click to Sort By Name" >Job <?php if($sortOrderName=='asc' && $showCursorName == 'on') {?><i class="fa fa-sort-asc text-right"></i><?php } elseif($sortOrderName=='desc' && $showCursorName == 'on') { ?><i class="fa fa-caret-up"></i> <?php }else {} ?></a></th>

          <th><a class="jc_black_link" href="<?php echo site_url('payments'.$PagingParam.'&sortfield=fromto&sortorder='.@$sortOrderFromName);?>" title="Click to Sort By From Name" >From / To &nbsp;<?php if(@$sortOrderFromName=='asc' && $showCursorFromName == 'on') {?><i class="fa fa-sort-asc text-right"></i><?php } elseif(@$sortOrderFromName=='desc' && $showCursorFromName == 'on') { ?><i class="fa fa-caret-up"></i> <?php }else {} ?></a> </th>

          <th><a class="jc_black_link" href="<?php echo site_url('payments'.$PagingParam.'&sortfield=amount&sortorder='.@$sortOrderAmount);?>" title="Click to Sort By Amount" >Amount <?php if(@$sortOrderAmount=='asc' && $showCursorAmount == 'on') {?><i class="fa fa-sort-asc text-right"></i><?php } elseif(@$sortOrderAmount=='desc' && $showCursorAmount == 'on') { ?><i class="fa fa-caret-up"></i> <?php }else {} ?></a></th>

          <th><a class="jc_black_link" href="<?php echo site_url('payments'.$PagingParam.'&sortfield=checknum&sortorder='.@$sortOrderCheckNum);?>" title="Click to Sort By Check Number" >Check# <?php if(@$sortOrderCheckNum=='asc' && $showCursorCheckNum == 'on') {?><i class="fa fa-sort-asc text-right"></i><?php } elseif(@$sortOrderCheckNum=='desc' && $showCursorCheckNum == 'on') { ?><i class="fa fa-caret-up"></i> <?php }else {} ?></a></th>

          <th><a class="jc_black_link" href="<?php echo site_url('payments'.$PagingParam.'&sortfield=note&sortorder='.@$sortOrderNote);?>" title="Click to Sort By Note" >Notes <?php if(@$sortOrderNote=='asc' && $showCursorNote == 'on') {?><i class="fa fa-sort-asc text-right"></i><?php } elseif(@$sortOrderNote=='desc' && $showCursorNote == 'on') { ?><i class="fa fa-caret-up"></i> <?php }else {} ?></a></th>

           <th><a  class="jc_black_link" href="<?php echo site_url('payments'.$PagingParam.'&sortfield=date&sortorder='.$sortOrderDate);?>" title="Click to Sort By Date" >Date  <?php if($sortOrderDate=='asc' && $showCursor == 'on') {?><i class="fa fa-sort-asc text-right"></i><?php } elseif($sortOrderDate=='desc' && $showCursor == 'on') { ?><i class="fa fa-caret-up"></i> <?php }else {} ?></a> </th>

          <th style="text-align:center;">Action</th>

        </tr>

      </thead>

      <tbody>

        

		

		<?php 
		if(check_privileges('payments')==true){
		if(isset($paymentRecords) && $paymentRecords!="") { 
			foreach($paymentRecords as $record){
				if($record['PeopleName']!=null){
					$FromName = $record['PeopleName'];	
				}elseif($record['VendorName']!=null){
					$FromName = $record['VendorName'];
				}elseif($record['ClientName']!=null){
					$FromName = $record['ClientName'];
				}elseif($record['miscellaneousName']!=null){
					$FromName = $record['miscellaneousName'];
				}else{
					$FromName = '';
				}



			?>

				<tr>
	
          <td scope="row" onclick="selectRow('<?php echo $record['PaymentID'] ?>')"><?php echo $record['Direction'];?></td>        
          <td class="text-success" onclick="selectRow('<?php echo $record['PaymentID'] ?>')"> <?php echo $record['Name'];?></td>
          <td class="text-success" onclick="selectRow('<?php echo $record['PaymentID'] ?>')"> <?php echo $FromName; if(strpos($record['Amount'], '-') !== false){	echo '(Refund)';}?> </td>
		    <td class="text-success" onclick="selectRow('<?php echo $record['PaymentID'] ?>')">  $<?php echo number_format(str_replace('-','',$record['Amount']),2);?></td>         
          <td class="text-success" onclick="selectRow('<?php echo $record['PaymentID'] ?>')"> <?php echo $record['CheckNum'];?></td>
          <td class="text-success" onclick="selectRow('<?php echo $record['PaymentID'] ?>')">
		  <a class="nocolor"  data-toggle="tooltip" title="<?php echo $record['Note'];?>">
		  <?php 
			  if(strlen($record['Note'])>50){
				echo substr($record['Note'],0,50)."...";
			  }else {
				   echo $record['Note'];
				  
			  }
			  ?>
			  </a>
		  </td>
		   <td class="text-success" onclick="selectRow('<?php echo $record['PaymentID'] ?>')"><?php  echo mdate($this->config->item('dateFormatString'),strtotime($record['Date'])); ?></td>
          <td style="vertical-align: middle;text-align:right;" class="text-muted">
		  <?php 

			 if(check_privileges('Edit-Payment')==true){ ?> 

		  <a href="<?php echo site_url('edit-payment/'.$record['PaymentID']);?>"><i class="glyphicon glyphicon-edit glyphiconEditCstm" title="Edit"></i> </a>

		   <?php }  if(check_privileges('Delete-Payment')==true){ ?>

		  <a href="<?php echo site_url('payments/delete/'.$record['PaymentID']);?>" onclick="return deletePayment();"><i class="glyphicon glyphicon-trash glyphiconTrashCstm"  title="Delete"></i></a>

		   <?php }  ?>

		  </td>

        </tr>

		<?php } } else { ?>

			<tr>

          <td    class="text-success" colspan="8" align="center" style="text-align:center">No Records found in database </td>

          

        </tr>

		<?php } } else { ?>
			
			<tr>

          <td    class="text-success" colspan="8" align="center" style="text-align:center">you have not permission of payment list. please contact to administrator. </td>        

        </tr>
			
			
		<?php } ?>

		

		

		<tr>

          <td    class="text-success" colspan="9" align="center" style="text-align:center"><?php echo $paginglinks;?> </td>
        </tr> 
      </tbody>
    </table>
     <div class="fright martop6">
     	<?php echo "Displaying $paging_result_start - $paging_result_end of $paging_result_total";?>
     </div>
	</div>
	<div class="add_deletepaging martop actionCstm postnRelatve">
   
	
	<div class="col-md-28 advance-search"><input type="button" name="SearchFormShowBottom" id="SearchFormShowBottom" value="Advanced Search" class="btn redbtn smallbtn btn-action">
		<?php if(check_privileges('Add-Payment')==true){ ?>
  <a href="<?php echo site_url('add-payment');?>" class="btn blackbtn smallbtn btn-action btn-mngnno">Add</a>
	<?php } ?>
	</div>
    <?php include 'searchpaymentformbottom.php';?>
	</div>
	</div>
	</div>
  </div>
	</div>
    </div>
	<script type="text/javascript">
	    $('.paymentaction').on('change', function() {
			  var action = this.value ;
			  var count = $(".Actioncheckbox:checked").length;
			  if(action!='' && count >0 ){
			  		if(count > 1){
					 	alert('You may perform action only one record at a time');
					}else{
						var ActionID = $( ".Actioncheckbox:checked").val();
						if(action=='edit'){
							location.href="<?php echo site_url('edit-payment');?>/"+ActionID;

						}else if(action=='delete'){
							if (confirm("Are you sure you want to delete this payment?")) {
								location.href="<?php echo site_url('payments/delete');?>/"+ActionID;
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