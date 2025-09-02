<?php 
$showSearchForm = 0;
if(isset($_GET['submit']) && $_GET['submit']!=""){
	$showSearchForm = true;
}
$showSearchFormBottom = 0;
if(isset($_GET['submitBottom']) && $_GET['submitBottom']!=""){
	$showSearchFormBottom = true;
}
?>	<script src="//ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js" type="text/javascript"></script>
    <script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>
<link rel="stylesheet" type="text/css" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.min.css" >
	<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.min.js"></script>	
	<script type="text/javascript">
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
		
		$('.first_name').autocomplete({			
			source: function( request, response ) {
				$.ajax({
					url : '<?php echo site_url('client/autocomplete');?>',
					dataType: "json",
					method: 'post',
					data: {
					   client_first_name: request.term,
					   
					},
					 success: function( data ) {
						 response( $.map( data, function( item ) {
							 
							return {
								label: item.Name,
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
					/*$('.search_first_name').val(ui.item.data.FirstName);
					$('.search_last_name').val(ui.item.data.LastName);*/
				$('.last_name').val(ui.item.data.LastName);					
					
				}     	
	    });
		
		
		$('.last_name').autocomplete({
				
			source: function( request, response ) {
				$.ajax({
					url : '<?php echo site_url('client/autocomplete');?>',
					dataType: "json",
					method: 'post',
					data: {
					   client_last_name: request.term,
					   
					},
					 success: function( data ) {
						 response( $.map( data, function( item ) {
							 
							return {
								label: item.LastName + ' ' + item.FirstName,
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
					/*$('.search_first_name').val(ui.item.data.FirstName);
					$('.search_last_name').val(ui.item.data.LastName);	*/
					$('.first_name').val(ui.item.data.FirstName);								
					
				}     	
	    });						 $('.client_name').autocomplete({		source: function( request, response ) {  		$.ajax({  			url : '<?php echo site_url('client/autocomplete');?>',  			dataType: "json",  			method: 'post',			data: {			   clientname: request.term,			},			 success: function( data ) {				 response( $.map( data, function( item ) {					return {						label: item.Name  ,						value: item.Name ,						data : item					}				}));			}  		});  	},		autoFocus: true, 		minLength: 0,		select: function( event, ui ) {				$('.client_name').val(ui.item.data.Name);			$('.client').val(ui.item.data.ClientID);					}			});		
	});
		 
		function deleteItem() {
			if (confirm("Are you sure you want to delete this client?")) {
			return true;
			}
			return false;
		}

		</script>
<div id="vendorpage">
<div class="maintopbg clientsbg1">	
<div class="ztitlesep bggreen col-md-23"><h2>Client Management</h2>
<input type="button" name="SearchFormShow" id="SearchFormShow" value="Advanced Search" class="btn redbtn btn-action">
			  <?php 
			 if(check_privileges('Add-Client')==true){ ?> 
			<a href="<?php echo site_url('add-client');?>" class="btn btn-action btn-mngnno blackbtn">Add</a>
			 <?php } ?>
</div>
<div class="clear invis"></div>
</div>

		<div class="custom-change-width">
		<div class="add_deletepaging row col-md-100 postnRelatve">
			<?php include 'searchclientform.php' ; ?>
        </div>
		</div>
        <div class="container text-center">
		<div class="table-responsive">
		<div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div>
									<div class="clear invis">&nbsp;</div>	
			 <div class="col-md-100 text-right margin-bottom-11 "> 			 				<?php include 'quicksearch.php';?>			 </div>
			
    <table class="table zredstyle nomar table-bordered table-striped" id="vendorpagetop">
      <thead>
        <tr class="txtalighright">
		
          <th><a class="jc_black_link" href="<?php echo site_url('client-management'.$SearchPaging.'&sortfield=name&sortorder='.$sortOrderName);?>" title="Click to Sort By Name" > Name  <?php if($sortOrderName=='asc' &&  $showCursorName=='on' ) { ?><i class="fa fa-sort-asc text-right"></i><?php } elseif($sortOrderName=='desc' &&  $showCursorName=='on' ) {  ?><i class="fa fa-caret-up"></i> <?php } else {} ?></a></th>
		  <th><a class="jc_black_link" href="<?php echo site_url('client-management'.$SearchPaging.'&sortfield=email&sortorder='.$sortOrderEmail);?>" title="Click to Sort By Name" > Email  <?php if($sortOrderEmail=='asc' &&  $showCursorEmail=='on' ) { ?><i class="fa fa-sort-asc text-right"></i><?php } elseif($sortOrderEmail=='desc' &&  $showCursorEmail=='on' ) {  ?><i class="fa fa-caret-up"></i> <?php } else {} ?></a></th>
		  
		  <th style="min-width:100px;">Jobs</th>
         <th><a class="jc_black_link" href="<?php echo site_url('client-management'.$SearchPaging.'&sortfield=address&sortorder='.$sortOrderAddress);?>" title="Click to Sort By Address">Address <?php if($sortOrderAddress=='asc' &&  $showCursorAddress=='on') { ?><i class="fa fa-sort-asc text-right"></i><?php } elseif($sortOrderAddress=='desc' &&  $showCursorAddress=='on') {  ?><i class="fa fa-caret-up"></i> <?php } ?></a></th>
          <th> <a class="jc_black_link"href="<?php echo site_url('client-management'.$SearchPaging.'&sortfield=city&sortorder='.$sortOrderCity);?>" title="Click to Sort By City">City &nbsp;<?php if($sortOrderCity=='asc' &&  $showCursorCity=='on') { ?><i class="fa fa-sort-asc text-right"></i><?php } elseif($sortOrderCity=='desc' &&  $showCursorCity=='on') { ?><i class="fa fa-caret-up"></i> <?php } ?></a></th>
          <th><a class="jc_black_link" href="<?php echo site_url('client-management'.$SearchPaging.'&sortfield=state&sortorder='.$sortOrderState);?>" title="Click to Sort By State">State <?php if($sortOrderState=='asc' &&  $showCursorState=='on' ) { ?><i class="fa fa-sort-asc text-right"></i><?php } else if($sortOrderState=='desc' &&  $showCursorState=='on') { ?><i class="fa fa-caret-up"></i> <?php } ?></a></th>
          <th><a class="jc_black_link" href="<?php echo site_url('client-management'.$SearchPaging.'&sortfield=zip&sortorder='.$sortOrderZip);?>" title="Click to Sort By Zip">Zip <?php if($sortOrderZip=='asc' &&  $showCursorZip=='on') { ?><i class="fa fa-sort-asc text-right"></i><?php } elseif($sortOrderZip=='desc' &&  $showCursorZip=='on') { ?><i class="fa fa-caret-up"></i> <?php } ?></a></th>
          <th><a class="jc_black_link" href="<?php echo site_url('client-management'.$SearchPaging.'&sortfield=phone&sortorder='.$sortOrderNumber);?>" title="Click to Sort By Number">Phone # <?php if($sortOrderNumber=='asc' &&  $showCursorNumber=='on' ) { ?><i class="fa fa-sort-asc text-right"></i><?php } elseif($sortOrderNumber=='desc' &&  $showCursorNumber=='on') { ?><i class="fa fa-caret-up"></i> <?php } ?></a></th>
          <th ><a class="jc_black_link" href="<?php echo site_url('client-management'.$SearchPaging.'&sortfield=notes&sortorder='.$sortOrderNotes);?>" title="Click to Sort By Note">Notes <?php if($sortOrderNotes=='asc' &&  $showCursorNotes=='on' ) { ?><i class="fa fa-sort-asc text-right"></i><?php } elseif($sortOrderNotes=='desc'  &&  $showCursorNotes=='on') {?><i class="fa fa-caret-up"></i> <?php } ?></a></th>
   	 <th style="min-width:175px;text-align:center;">Action</th>
        </tr>
      </thead>
      <tbody>
		<?php 			if(check_privileges('clients')==true){		if(isset($clientRecords) && $clientRecords!="") {
			foreach($clientRecords as $record){
		      ?>		  <tr>	
          <td scope="row" onclick="selectRow('<?php echo $record['ClientID'] ?>')" ><?php echo $record['FirstName'] . ' '.$record['LastName'];?></td>
		    <td scope="row"><a href="mailto:<?php echo $record['Email'];?>"><?php echo $record['Email'];?></a></td>
			<td scope="row"><?php  if($record['TotalJob']==1){ echo '<a href="'.site_url('view-job/'.$record['JobBaseID']).'">'.$record['TotalJob'].' Jobs </a>'; }elseif($record['TotalJob']>1){ echo '<a href="'.site_url('jobs?client='.$record['ClientID'].'&submit=Search').'">'.$record['TotalJob'].' Jobs </a>'; }else { echo $record['TotalJob'].' Job'; }?></td>
          <td class="text-success" onclick="selectRow('<?php echo $record['ClientID'] ?>')" > <?php echo $record['AddressLine1'];?></td>
          <td class="text-success" onclick="selectRow('<?php echo $record['ClientID'] ?>')"> <?php echo $record['City'];?></td>
          <td class="text-success" onclick="selectRow('<?php echo $record['ClientID'] ?>')">  <?php echo $record['State'];?></td>
          <td class="text-success" onclick="selectRow('<?php echo $record['ClientID'] ?>')"> <?php echo $record['Zip'];?></td>
          <td class="text-success" onclick="selectRow('<?php echo $record['ClientID'] ?>')"> <?php  if($record['Number']!=""){
			  if($record['AreaCode']!=""){
				  echo '('.$record['AreaCode'].')-';			  }
			  echo $record['Number'];
		  }?></td>
          <td class="text-success" onclick="selectRow('<?php echo $record['ClientID'] ?>')"><?php echo $record['Note'];?></td>
		 <td style="vertical-align: middle;text-align:right;" class="text-muted">
		   <?php 
			 if(check_privileges('edit-client')==true){ ?>
		  <a href="<?php echo site_url('edit-client');?>/<?php echo $record['ClientID']?>"><i class="fa fa-pencil-square-o fa-2x"></i>  </a>
			 <?php } ?>
			  <?php 
			 if(check_privileges('delete-client')==true){ ?> 
		  <a href="<?php echo site_url('client/delete');?>/<?php echo $record['ClientID']?>" onclick="return deleteItem();"><i class="fa fa-times-circle-o fa-2x"></i></a>
			 <?php } ?>
			 <a href="<?php echo site_url('client/addjob?client='.$record['ClientID']);?>"><img src="<?php echo SITE_THEME;?>/default/assets/img/add_job5.png" style="padding-bottom:10px;" ></a>			 </td>
        </tr>
		<?php } }else { ?>
			<tr>
          <td    class="text-success" colspan="10" align="center" style="text-align:center">No Records found in database </td>
        </tr>			<?php }  }?>
        <tr>
          <td class="text-success" colspan="11" align="center" style="text-align:center"><?php echo $paginglinks;?> </td>
        </tr>
      </tbody>
    </table>
    <div class="fright martop6">
    	<?php echo "Displaying $paging_result_start - $paging_result_end of $paging_result_total";?>
    </div>
	</div>
	<div class="add_deletepaging martop actionCstm postnRelatve">
   
	<div class="col-md-28 advance-search"><input type="button" name="SearchFormShowBottom" id="SearchFormShowBottom" value="Advanced Search" class="btn redbtn smallbtn btn-action">
	<?php if(check_privileges('add-client')==true){ ?>
  <a href="<?php echo site_url('add-client');?>" class="btn blackbtn smallbtn btn-action btn-mngnno">Add</a>
	<?php } ?>
	</div>
		<?php include 'searchclientformbottom.php';?>

    </div>
	</div>
	
	</div>
	</div>
	
		<script type="text/javascript">
	    $('.clientaction').on('change', function() {
			  var action = this.value ;
			  var count = $(".Actioncheckbox:checked").length;
			  if(action!='' && count >0 ){
			  		if(count > 1){
					 	alert('You may perform action only one record at a time');
					}else{
						var ActionID = $( ".Actioncheckbox:checked").val();
						if(action=='edit'){
							location.href="<?php echo site_url('edit-client');?>/"+ActionID;

						}else if(action=='delete'){
							if (confirm("Are you sure you want to delete this client?")) {
								location.href="<?php echo site_url('client/delete');?>/"+ActionID;
							}
							return false;

						}else if(action=='addjob'){
						
								location.href="<?php echo site_url('add-job');?>";
							

						}else{
							
							//location.href="<?php echo site_url('add-scenario');?>/"+ActionID;
						}
					}
			 }else{
			 	alert('Please chose any one action and checked one checkbox');
			 }
		});
    </script>