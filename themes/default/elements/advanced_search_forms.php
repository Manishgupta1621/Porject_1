<form name="site_search_form" id="site_search_form" method="get" action="<?php echo site_url('jobs');?>" >

<div class="row" id="site_search_header_div">
	<div class="col-md-20 side_srch pageSelectionCategory">
		<div class="page-section">
		<label class="col-md-40 pageRedColor">Page :</label> 
		<div class="sidesrch_select catagoryTypeDisplay">
		<select name="ASpage_name" id="ASpage_name" onchange="select_search_area(this.value)" class="form-control" >
			<option value="">Select Page</option>
			<?php if(check_privileges('jobs-page')==true) { ?>
			<option value="Job" selected="selected">Jobs</option>
			<?php } 
			if(check_privileges('vendors-page')==true) {
			?>
			<option value="Vendor">Vendor</option>
			<?php } 
			if(check_privileges('payments-page')==true) {
			?>
			<option value="Finance">Finance</option>
			<?php } 
			if(check_privileges('clients-page')==true) {
			?>
			<option value="Client">Client</option>
			<?php } 
			if(check_privileges('people-page')==true) {
			?>
			<option value="People">People</option>
			<?php }
            
             if(check_privileges('business-cards-page')==true) {
			?>
			<option value="business_card">Business Cards</option>
			<?php }
			?>
						
						
			<option value="reports">Report</option>
				
		</select>
		</div>
		<?php
		$nextitem = getBreadcrumb();
		if($nextitem!=''){
		?>
		<div class="sidesrch_select breadcrmbTop">
		<i class="fa fa-chevron-right" aria-hidden="true"></i> <span><?php echo $nextitem;?></span>
		</div>
		<?php } ?>
		</div>
	</div>
	<div class=" col-md-15 side_srch mob_btn_addfilter">
		<div class=" sidesrch_select " >
			<select class="form-control job_search_filter" name="advance_site_filter_mobile" id="advance_site_filter_mobile">
				<option value="" selected="selected">Add Filter</option>
				<option value="job_number" >Job#</option>
				<option value="client" >Client</option>
				<option value="rep">Rep</option>
				<option value="contract">Contract$</option>
				<option value="date">Date</option>
			</select>
		</div>
		
		
		
		
		</div>
		
	<div class="col-md-80 filter_area pages_main_div">
	<div class="col-md-20 side_srch job_search " id="job_status_opt_div">
		<div class="sidesrch_select">
		<?php if (isset($_GET['showleads'])) {
			$_GET["job_status_modal"] = '1';
		}
		if (isset($_GET['showcappeds'])) {
			$_GET["job_status_modal"] = '8';
		}
		if (isset($_GET['showalljob'])) {
			$_GET["job_status_modal"] = 'all_status';
		}
		if (isset($_GET['showactives'])) {
			$_GET["job_status_modal"] = '';
		}
		
		?>
			<select class="form-control" name="job_status_modal" id="job_status_modal">
			
			<option value="all_status" <?php if($_GET["job_status_modal"]=='all_status'){ echo 'selected="selected"'; } ?>>All </option>
			
			<option value="" <?php if(!isset($_GET["job_status_modal"]) || isset($_GET["job_status_modal"]) && $_GET["job_status_modal"]==''){ echo 'selected="selected"'; } ?>>Active</option>
			<?php    
			foreach($ASJobStatus	 as $status) { 
				$selectedJobStatus = '';  
				if( isset($_GET["job_status_modal"]) && $_GET["job_status_modal"] == $status['JobStatusID'] ) {
					$selectedJobStatus = 'selected="selected"';  
				}elseif($status['JobStatusName']=='Active'){
					$selectedJobStatus = 'selected="selected"';  
				}  
			?>
			<option value="<?php echo $status['JobStatusID'];?>" <?php echo $selectedJobStatus;?>><?php echo $status['JobStatusName'];?> </option>
			<?php } ?>
			</select>
			</div>
	</div>
	
	
	<div class=" col-md-15 side_srch report_search " id="report_status_opt_div" style="display:none">
		<div class="sidesrch_select">
			<select class="form-control" name="report_status_modal" id="report_status_modal" onchange="select_search_area('reports',1)">
			<option value="" >Report Section</option>
			<?php
			if(check_privileges('commission-reports')==true) {
			?>
			<option value="reports_commission">Commission Report</option>
			<?php }
			if(check_privileges('commission-reports')==true) {
			?>
			<option value="reports_jobs">Jobs Report</option>
			<?php }
            if(check_privileges('commission-reports')==true) {
			?>
			<option value="reports_profit">Profit Loss</option>
			<?php }
            if(check_privileges('commission-reports')==true) {
			?>
			<option value="reports_subscription">Subscription Report</option>
			<?php }
			
			?>
			</select>
			</div>
	</div>
	
	<!--<div class=" col-md-20 side_srch hiddenarea" id="job_number_div" >
	<label class="col-md-40">Job # :</label> 
	 <div class="sidesrch_select">
	 <input type="text" class="form-control job_number_auto job_number ui-autocomplete-input ui-autocomplete-loading" name="job_number" onblur="setSiteFilter('job')"  >
	</div>
	</div>-->
	
	<div id="siteSearchAppendArea" >
	  
	</div>
	
	<!--<div class=" col-md-20 side_srch hiddenarea" id="job_date_div" >
	 <div class="sidesrch_select">
	 <input type="text" class="form-control job_number_auto job_number ui-autocomplete-input ui-autocomplete-loading" name="job_number" onblur="setSiteFilter('job')"  >
	 </div>
	</div>-->
	<!--   onchange="display_options(this.value)"    -->
	

	<!-- <a href="#" id="site_export_link" class="btn greenbtn "  > Export</a>-->
	</div>
	</div>
	<div class="col-md-20 side_srch desktopAddfilterBtn" >
	<div class=" sidesrch_select " >
		<select class="form-control job_search_filter" name="advance_site_filter" id="advance_site_filter">
			<option value="" selected="selected">Add Filter</option>
			<option value="job_number" >Job#</option>
			<option value="client" >Client</option>
			<option value="rep">Rep</option>
			<option value="contract">Contract$</option>
			<option value="date">Date</option>
		</select>
	</div>
	
	</div>
	
	<!-- Moved to be static below search options(from above divs/href comment)-->
		<div class="outrBtn_row">
	<div class=" col-md-6 col-xs-15 side_srch " id="job_number_div" >
		<button name="submit2" class="double_btn greenbtn btn " type="submit">Search</button>
	</div>
	<div class=" col-md-6 side_srch col-xs-15"  id="export">
<button name="export" class="double_btn greenbtn btn " type="submit">Export</button>
	
	<?php
		//Robert JobCapper, 10/31/2018, Hiding # of Records next to site search
		//if (!empty($this->session->userdata('user_id'))) {
			// echo $this->session->userdata('totalRecords'); die;
			//echo 'Total No. Of Records '. $this->session->userdata('totalRecords') ;
		//}
	?>
	</div>
	
</div>

<input type="hidden" name="sortfield" value="<?php echo $_GET["sortfield"];?>" />
<input type="hidden" name="sortorder" value="<?php echo $_GET["sortorder"];?>" />
</form>
