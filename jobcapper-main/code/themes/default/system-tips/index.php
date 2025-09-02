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
	$(document).ready(function() {
// Datepicker Popups calender to Choose date.
	$(function() {
		$("#start_date").datepicker();
		$( "#start_date" ).datepicker( "option", "dateFormat", "dd/mm/y" );
		$("#end_date").datepicker();
		$( "#end_date" ).datepicker( "option", "dateFormat", "dd/mm/y" );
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

		 });

});	

	function deleteItem() {
		if (confirm("Are you sure you want to delete this system tip?")) {
		return true;
		}
		return false;
	}

		</script>

<div id="vendorpage">
  <div class="maintopbg sceneriobg1">
    <div class="container text-center">
      <div class="page-name-display">
        <h2>System <strong>Tips</strong></h2>
      </div>
      <div class="text-left page-name-btns">
        <?php  if(check_privileges('add-systemtip')==true){ ?>
        <a href="<?php echo site_url('systemtip/add');?>" class="btn greenbtn btn-action btn-mngnno">Add</a>
        <?php } ?>
      </div>
    </div>
  </div>
  <div class="container text-center">
    <div class="table-responsive">
      <div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div>
      <div class="col-md-90 col-sm-85 col-xs-75 text-left margin-bottom-11"> </div>
      <div class="col-md-10 col-sm-15 col-xs-25 text-right margin-bottom-11"> <?php echo paginationDropdown();?> </div>
      <div class="top-margin">
      
      
       <div class="mobile_only_table mobile_accordian">
      
          <div class="table_head_parent">
            <div class="table_row txtalighright">
              
              <div class="table_head">Message </div>
              <div class="table_head">Date Added </div>
              <div class="table_head">Action </div>
            </div>
          </div>
          <div class="table_data_parent">
          <div class="accordion">
            <?php if(isset($tipRecords) && $tipRecords!="") { 			

			foreach($tipRecords as $record){
				
						

		?>
        <h3><i><?php echo mdate($this->config->item('dateFormatString'),strtotime($record['CreatedAt']));?></i><span><?php echo $record['Message'];?></span></h3>
            <div class="table_row">
             
              <div class="table_data" scope="row"><?php echo $record['Message'];?></div>
              <div class="table_data"><?php echo mdate($this->config->item('dateFormatString'),strtotime($record['CreatedAt']));?></div>
              <div class="table_data"><?php
			 if(check_privileges('edit-system-tip')==true){ ?>
                <a href="<?php echo site_url('systemtip/edit/'.$record['ID']);?>" title='Edit '><i class="fa fa-edit table_ico yellow_ico" title="Edit"></i></a>
                <?php }  if(check_privileges('delete-system-tip')==true){ ?>
                <a href="<?php echo site_url('systemtip/delete/'.$record['ID']);?>" onclick="return deleteItem();" title='Delete Message'> <i class="fa fa-close table_ico red_ico"  title="Delete"></i></a>
                <?php } ?>
                 <div class="clear"></div>
                </div>
            </div>
            <?php } }else { ?>
            <h3>No data found</h3>
              <div class="no_data_found table_row">
           
              <div class="table_data text-center">No Records found in database </div>
            </div>
            <?php } ?>
            
          </div></div>
      <div class="mobile_pagination top-margin"><?php echo $paginglinks;?></div>
       </div>
       
       
       
        <table class="table nomar zredstyle table-bordered table-striped font-table mobiletable desktop_table" id="vendorpagetop">
          <thead>
            <tr class="txtalighright">
              <th></th>
              <th width="70%">Message </th>
              <th width="20%">Date Added </th>
              <th width="25%">Action </th>
            </tr>
          </thead>
          <tbody>
            <?php if(isset($tipRecords) && $tipRecords!="") { 			

			foreach($tipRecords as $record){
				
						

		?>
            <tr>
              <td scope="row">&nbsp;</td>
              <td scope="row"><?php echo $record['Message'];?></td>
              <td class="text-success"><?php echo mdate($this->config->item('dateFormatString'),strtotime($record['CreatedAt']));?></td>
              <td style="vertical-align: middle;" class="text-muted"><?php
			 if(check_privileges('edit-system-tip')==true){ ?>
                <a href="<?php echo site_url('systemtip/edit/'.$record['ID']);?>" title='Edit '><i class="fa fa-edit table_ico yellow_ico" title="Edit"></i></a>
                <?php }  if(check_privileges('delete-system-tip')==true){ ?>
                <a href="<?php echo site_url('systemtip/delete/'.$record['ID']);?>" onclick="return deleteItem();" title='Delete Message'> <i class="fa fa-close table_ico red_ico"  title="Delete"></i></a>
                <?php } ?></td>
            </tr>
            <?php } }else { ?>
            <tr class="no_data_found">
              <td    class="text-success" colspan="8" align="center" style="text-align:center">No Records found in database </td>
            </tr>
            <?php } ?>
            <tr class="no_data_found">
              <td    class="text-success" colspan="8" align="center" style="text-align:center"><?php echo $paginglinks;?></td>
            </tr>
          </tbody>
        </table>
        <div class="clear"></div>
      </div>
      
    </div>
    <div class="col-md-100 small_row_release top-margin">
    <div class="row">
     <div class="col-xs-40 text-left"> <a href="<?php echo site_url('systemtip/add');?>" class="btn greenbtn smallbtn btn-action btn-mngnno">Add</a> </div>
    <div class="col-xs-60 text-right"><?php echo "Displaying $paging_result_start - $paging_result_end of $paging_result_total";?> </div>
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
	    $('.scenarioaction').on('change', function() {
			  var action = this.value ;
			  var count = $(".Actioncheckbox:checked").length;
			  if(action!='' && count >0 ){
			  		if(count > 1){
					 	alert('You may perform action only one record at a time');
					}else{
						var ActionID = $( ".Actioncheckbox:checked").val();
						if(action=='edit'){
							
							var scenarioID =	$("#scenarioID_"+ActionID).val();
							location.href="<?php echo site_url('edit-scenario');?>/"+scenarioID;

						}else if(action=='delete'){
							if (confirm("Are you sure you want to delete this people?")) {
								location.href="<?php echo site_url('scenarios/delete');?>/"+ActionID;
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
