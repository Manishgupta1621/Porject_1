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
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery-1.10.2.js"></script>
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

	function deleteScenario() {
		if (confirm("Are you sure you want to delete this Scenario?")) {
		return true;
		}
		return false;
	}
	
	function editSlam(id){
		window.location.href="<?php echo base_url()?>slam/addSlam/"+id;
	}

		</script>

<div id="vendorpage">
  <div class="maintopbg sceneriobg1">
    <div class="container text-center">
      <div class="page-name-display">
        <h2>Slam <strong>Management</strong></h2>
      </div>
	  <?php if($_GET['debug']==1){ ?>
      <div class="text-left page-name-btns">
        <input type="button" name="SearchFormShow" id="SearchFormShow" value="Advance Search" class="btn redbtn btn-action">
      </div>
	  <?php } ?>
    </div>
  </div>
  <div class="custom-change-width slam_top_btns">
    <div class="add_deletepaging col-md-100 postnRelatve">
      <?php include 'searchscenarioform.php' ; ?>
    </div>
  </div>
  <div class="container text-center">
    <div class="table-responsive">
      <div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div>
      <div class="text-right margin-bottom-11">
        <?php  if(check_privileges('Add-Scenario')==true){ ?>
        <a href="<?php echo site_url('slam/add');?>" class="btn greenbtn btn-action">Add Slam</a>
        <?php } ?>
      </div>
      <div>
        <div class="mobile_only_table mobile_accordian">
          <div class="table_head_parent">
            <div class="table_row txtalighright">
              <div class="table_head">Job Id</div>
              <div class="table_head">Estimate</div>
              <div class="table_head">Estimated Expenses </div>
              <div class="table_head">Estimated Profit </div>
              <div class="table_head">Estimated Commissions </div>
              </tr>
            </div>
          </div>
          <div class="table_data_parent">
            <div class="accordion">
              <?php
		//echo "<pre>";print_r($estimateDetail);die;
		if(!empty($estimateDetail)){
			foreach($estimateDetail as $detail){?>
              <h3><i>#<?php echo $detail->JobID?></i><span>$<?php echo $detail->Estimate?></span></h3>
              <div class="table_row" onclick="editSlam(<?php echo $detail->JobID?>)" style="cursor:pointer;">
                <div class="table_data"><?php echo $detail->JobID?></div>
                <div class="table_data"><?php echo $detail->Estimate?></div>
                <div class="table_data"><?php echo $detail->Expenses?></div>
                <div class="table_data">
                  <?php 
				$profit=$detail->Estimate-$detail->Expenses;
			echo number_format($detail->Estimate-$detail->Expenses,2)?>
                </div>
                <div class="table_data">
                  <?php if($detail->CommissionOnProfit!='0.00' && ($profit>0)){
				echo number_format($profit*($detail->CommissionOnProfit/100),2);
				//echo $detail->CommissionOnProfit;
			}else{
				echo '0.00';
			}
			?>
                </div>
              </div>
              <?php } }else{  ?>
              <h3>No data found</h3>
              <div class="no_data_found table_row">
                <div class="table_data no_data_found">
                  <center>
                    No record found
                  </center>
                </div>
              </div>
              <?php } ?>
            </div>
          </div>
          <div class="mobile_pagination top-margin"><?php echo $paginglinks;?></div>
        </div>
        <table class="table nomar zredstyle table-bordered table-striped font-table mobiletable desktop_table" id="vendorpagetop" border="0"  cellpadding="0" cellspacing="0">
          <thead>
            <tr class="txtalighright">
              <th width="22%">Job Id</th>
              <th width="24%">Estimate</th>
              <th width="25%">Estimated Expenses </th>
              <th width="16%">Estimated Profit </th>
              <th width="19%">Estimated Commissions </th>
            </tr>
          </thead>
          <tbody>
            <?php
		//echo "<pre>";print_r($estimateDetail);die;
		if(!empty($estimateDetail)){
			foreach($estimateDetail as $detail){?>
            <tr onclick="editSlam(<?php echo $detail->JobID?>)" style="cursor:pointer;">
              <td><?php echo $detail->JobID?></td>
              <td><?php echo $detail->Estimate?></td>
              <td><?php echo $detail->Expenses?></td>
              <td><?php 
				$profit=$detail->Estimate-$detail->Expenses;
			echo number_format($detail->Estimate-$detail->Expenses,2)?></td>
              <td><?php if($detail->CommissionOnProfit!='0.00' && ($profit>0)){
				echo number_format($profit*($detail->CommissionOnProfit/100),2);
				//echo $detail->CommissionOnProfit;
			}else{
				echo '0.00';
			}
			?></td>
            </tr>
            <?php } }else{  ?>
            <tr>
              <td class="no_data_found" colspan="5"><center>
                  No record found
                </center></td>
            </tr>
            <?php } ?>
            <tr class="no_data_found">
              <td class="text-success" colspan="5" align="center" style="text-align:center"><?php //echo $paginglinks;?></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <div class="add_deletepaging row actionCstm postnRelatve martop">
      <div class="col-md-100 advance-search-bottom text-right">
		<?php if($_GET['debug']==1){ ?>
        <input type="button" name="SearchFormShowBottom" id="SearchFormShowBottom" value="Advance Search" class="btn redbtn smallbtn btn-action pull-left"/>
		<?php } ?>
        <a href="<?php echo site_url('slam/add');?>" class="btn greenbtn btn-action">Add Slam</a> </div>
      <?php include 'searchscenarioformbottom.php';?>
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
