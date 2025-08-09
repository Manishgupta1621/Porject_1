<?php //pr($getCompantList);?>
<script>
function assign_person(JobID,JobPreset,JobNumber){  
    $.ajax({   
      type: "POST",   
      url:  "<?php echo site_url('ajaxdata/assign_person');?>",   
      data: {JobID:JobID,JobNumber:JobNumber,JobPreset:JobPreset},  
      success: function(resp){   
        $('#myModal_1').html(resp).modal();   
        
      }   
    });   
}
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
function change_sales_person(JobID,JobPreset,JobNumber,JobAssigmentID,PersonID){  
    $.ajax({   
      type: "POST",   
      url:  "<?php echo site_url('ajaxdata/change_sales_person');?>",   
      data: {JobID:JobID,JobNumber:JobNumber,JobPreset:JobPreset,JobAssigmentID:JobAssigmentID,PersonID:PersonID},  
      success: function(resp){   
        $('#myModal_1').html(resp).modal();   
        
      }   
    });   
}
   function assign_manager(PersonID){  
    $.ajax({   
      type: "POST",   
      url:  "<?php echo site_url('ajaxdata/assign_manager');?>",   
      data: {PersonID:PersonID},  
      success: function(resp){   
        $('#myModal_1').html(resp).modal();
      }   
    });   
   } 
function searchTopsalesPerson(timeDuration){
			jQuery(document).ajaxStart(function () {
			//show ajax indicator
				ajaxindicatorstart('loading data.. please wait..');
			}).ajaxStop(function () {
			//hide ajax indicator
				ajaxindicatorstop();
			});
	
	$.ajax({    type: "POST",
          				url:  "<?php echo site_url('ajaxdata/TopSalesPersonList');?>",
          				data: {timeDuration:timeDuration},
          				dataType: "json",					
          				success: function(resp){
					
								var trHTML = '';
								var SalesPersonSno = 1;
								$.each(resp, function (i, item) {
									trHTML += '<tr><td>' + SalesPersonSno + '</td><td>' + item.FirstName + '</td><td>' + item.CompanyName + '</td><td>$' + item.TotalSales + '</td></tr>';
									SalesPersonSno++;
								});
								if(trHTML==''){
									trHTML = '<tr><td colspan="4">No record(s) found</td></tr>';
									
								}
								
								$('#view-top-sales-person-list').html(trHTML);
				
						}
          		});
	
	
}
  function show_my_activity(CheckBoxArg){
	  jQuery(document).ajaxStart(function () {
			//show ajax indicator
				ajaxindicatorstart('loading data.. please wait..');
			}).ajaxStop(function () {
			//hide ajax indicator
				ajaxindicatorstop();
			});
		if( $('#activity-list :selected').length > 0){
        //build an array of selected values
			var selectednumbers = [];
			$('#activity-list :selected').each(function(i, selected) {
				selectednumbers[i] = $(selected).val();
			});
		}
		 if($(CheckBoxArg).is(':checked')){
			$.ajax({
				url: '<?php echo site_url('dashboard/getCompanyactivityList');?>',
				data: {'ActivityIds':selectednumbers,'Limit':'Yes','SearchWithUserID':'Yes'},
				type: 'POST',
				success: function(data) {
					$("#display-activity-list").html(data);	
				}
			});	
		 }else{
			$.ajax({
				url: '<?php echo site_url('dashboard/getCompanyactivityList');?>',
				data: {'ActivityIds':selectednumbers,'Limit':'Yes','SearchWithUserID':'No'},
				type: 'POST',
				success: function(data) {
					$("#display-activity-list").html(data);			  
				}
			});
		 } 
  } 
</script>
<div class="container custmWrper mediaDashbrdScreen">	
<?php /*<a href="<?php echo site_url('dashboard/splash_screen');?>" class="splash-screen-dashboard">Splash Screen</a>*/?>
<div class="col-md-100">
	<div class="adminDashOuter text-center">
	<div class="col-md-100 dashboardSubscriptionLog">
		<h2><span class="glyphicon glyphicon-user"></span> <?php echo getUserRoleName($this->session->userdata('UserRoleID'));?> <a href="<?php echo site_url('dashboard/subscription_log');?>">Subscription Log</a></h2>
		</div>
		
		<?php /*<div class="col-md-20">
		<form name="company_location_form" id="company_location_form" method="post" action="<?php echo site_url('dashboard/location');?>">
			<select class="form-control" id="company_location" name="company_location" onchange="this.form.submit()">
			<option value="">Select Company Location</option>
				  <?php if(isset($getCompantList) && is_array($getCompantList) && count($getCompantList)) { 
					foreach($getCompantList as $record) {
					$selectedCompanyLocation = '';
					if($this->session->userdata('CompanyID')==$record['CompanyID']){
						$selectedCompanyLocation = 'selected="selected"';
					}
					?>
					<option value="<?php echo $record['CompanyID'];?>" <?php echo $selectedCompanyLocation;?>><?php echo $record['CompanyName'];?></option>
				  <?php } }?>
				  </select>
				  </form>
				  </div>*/?>
	</div>
</div>
<!--Activity  Start-->
<div class="col-md-100 margin-top-10">
		<div class="table-responsive cstmDashboardTable">
		<?php include 'subscription-info.php';?>
			<div class="activity_block">
            <div class="col-md-50">
            <div class="actionSection">
		<div class="borderHolder">
			<div class="borderRedRight"></div>
			<span class="glyphicon glyphicon-dashboard glyphiconCstm"></span>
		</div>
		<div class="actionName">
			<h3>Summary</h3>
		</div>
	</div>
            <table class="table table-striped custab">
				<tr><td align="left">you have <a href="javascript:void(0)" onclick="getleads()"><?php echo $CountJobLeadNotification;?> </a>new <a href="<?php echo site_url('leads');?>">leads</a>.</td></tr>
                <tr><td>you have <?php echo $countAssignedJob;?> assigned tasks.</td></tr>
				<tr><td>you have <a href="javascript:void(0)" onclick="getHandshakeRequest()"><?php echo $getpendingRequestList;?> handshake(s) pending.</a></td></tr>
			<tr><td> you have   
			<a href="javascript:void(0)" onclick="getKeyRequest()"><?php echo $getpendingKeyList;?>  key(s) pending</a></td></tr>
			</table></div>		
			<div class="col-md-50">
			<div class="actionSection announcement-panel">
		<div class="borderHolder">
			<div class="borderRedRight"></div>
			<span class="glyphicon glyphicon-bullhorn glyphiconCstm"></span>
		</div>
		<div class="actionName heading-announcement">
			<h3 class="clickable announcement-pos">ANNOUNCEMENTS
			<i class="glyphicon glyphicon glyphicon-plus position-announcement"></i></h3>
		</div>
		<div class="systemDetails announcement-body">
		<div class="detailsSection-first">
				<h2><a href="">JOBCAPPER SYSTEM ANNOUNCEMENTS</a></h2>
			</div>
		</div>
</div>	 
		</div>
        </div>
</div>
<?php if(check_privileges('show-unassigned-leads')==true){ ?>	
<div class="col-md-100">
<div class="col-md-100 margin-top-10">
	<div class="actionSection">
		<div class="borderHolder">
			<div class="borderRedRight"></div>
			<span class="glyphicon glyphicon-usd glyphiconCstm"></span>
		</div>
		<div class="actionName">
			<h3>Unassigned  Lead</h3>
		</div>
	</div>	
		<div class="table-responsive cstmDashboardTable ">		
			<div><p class="succeess" id='friendsucceess'></p></div>
			<table class="table table-striped custab">
				<thead>				
					<tr>
						<th>Job#</th>
						<th>Client Name</th>
						<th>Company Name</th>
						<th>Job Status</th>	
<th>Action</th>						
					</tr>
					</thead>
				<tbody >
					<?php
				if(isset($UnAssignedLeads) && is_array($UnAssignedLeads) && count($UnAssignedLeads)>0){
				foreach($UnAssignedLeads as $jobleadrecord){ ?>
				<tr>
					<td><a href="<?php echo site_url('view-job/'.$jobleadrecord['JobBaseID']);?>"><?php echo $jobleadrecord['JobPreset']."-".$jobleadrecord['JobNumber'];?></a></td>
					<td><a href="<?php echo site_url('client/view/'.$jobleadrecord['ClientID']);?>"><?php echo $jobleadrecord['ClientName'];?></a></td>
					<td><?php echo $jobleadrecord['CompanyName'];?></td>
					<td><a href="<?php echo site_url('view-job/'.$jobleadrecord['JobBaseID']);?>">Lead</a></td>
					<td><a href="javascript:void(0)" onclick="assign_person(<?php echo $jobleadrecord['JobID'];?>,'<?php echo $jobleadrecord['JobPreset'];?>','<?php echo $jobleadrecord['JobNumber'];?>')">Assign </a></td>	
				</tr>
				<?php } ?>
				<tr>
					<td colspan="4" style="text-align: right !important;padding-right:30px;"><a href="<?php echo site_url('activity/index');?>">view more</a></td>
				</tr>
				<?php  }else { ?>
				<tr><td colspan="5">No new un-assigned lead now.</td></tr>
				<?php } ?>				
				</tbody>
			</table>
		</div>
</div>
</div>
<?php } ?>
<div class="col-md-100">
<div class="col-md-100 margin-top-10">
	<div class="actionSection">
		<div class="borderHolder">
			<div class="borderRedRight"></div>
			<span class="glyphicon glyphicon-barcode glyphiconCstm"></span>
		</div>
		<div class="actionName">
			<h3>Assigned  Lead</h3>
		</div>
	</div>
			<div class="table-responsive cstmDashboardTable ">		
			<div><p class="succeess" id='friendsucceess'></p></div>
			<table class="table table-striped custab" id="person-assigned-lead-table">
				<thead>
					<tr>
						<th>Job No</th>
						<th><a href="javascript:void(0)" class="asc" id="sortable-assign-sales-person">Sales Person</a></th>
						<th>Client Name</th>
						<?php /*<th>Company Name</th>*/?>
						<th>Job Status</th>						
					</tr>
					</thead>
				<tbody id="AssignedLeadsData">
					<?php
					//pr($AssignedLeads);die;
				if(isset($AssignedLeads) && is_array($AssignedLeads) && count($AssignedLeads)>0){
				foreach($AssignedLeads as $jobleadrecord){ ?>
				<tr>
					<td><a href="<?php echo site_url('view-job/'.$jobleadrecord['JobBaseID']);?>"><?php echo $jobleadrecord['JobPreset']."-".$jobleadrecord['JobNumber'];?></a></td>
					<td><a href="javascript:void(0)" onclick="change_sales_person(<?php echo $jobleadrecord['JobID'];?>,'<?php echo $jobleadrecord['JobPreset'];?>','<?php echo $jobleadrecord['JobNumber'];?>','<?php echo $jobleadrecord['JobAssigmentID'];?>','<?php echo $jobleadrecord['PersonID'];?>')"><?php echo $jobleadrecord['SalePersonName'];?></a></td>
					
				<td><a href="<?php echo site_url('client/view/'.$jobleadrecord['ClientID']);?>"><?php echo $jobleadrecord['ClientName'];?></a></td>
					<?php /*<td><?php echo $jobleadrecord['CompanyName'];?></td>*/?>
					<td><a href="<?php echo site_url('view-job/'.$jobleadrecord['JobBaseID']);?>">Lead </a></td>
				</tr>
				<?php } ?>
				<tr>
					<td colspan="4" style="text-align: right !important;padding-right:30px;"><a href="<?php echo site_url('activity/index');?>">view more</a></td>
				</tr>
				<?php  }else { ?>
				<tr><td colspan="5">No new assigned lead now.</td></tr>
				<?php } ?>				
				</tbody>
			</table>
		</div>
</div>
</div>
<div class="col-md-100">
<div class="col-md-100 margin-top-10">
	<div class="actionSection">
		<div class="borderHolder">
			<div class="borderRedRight"></div>
			<span class="glyphicon glyphicon-user glyphiconCstm"></span>
		</div>
		<div class="actionName">
			<h3>Assign Sales Manager</h3>
		</div>
	</div>
			<div class="table-responsive cstmDashboardTable  ">		
			<div><p class="succeess" id='friendsucceess'></p></div>
			<table class="table table-striped custab" id="assigned_sales_person_list-table">
				<thead>
					<tr>
						<th>S.No</th>
							<th><a href="javascript:void(0)" class="asc" id="sortable-manager-sales-person">Sales Person</a></th>
						
						<th>Sales Manager </th>							
						<th>Action</th>						
					</tr>
					</thead>
				<tbody id="assigned_sales_person_list" >
					<?php
					//pr($SalesPersonList);die;
				if(isset($SalesPersonList) && is_array($SalesPersonList) && count($SalesPersonList)>0){
				$countSalesPerson = 1;
				foreach($SalesPersonList as $list){ ?>
				<tr>
					<td><?php echo $countSalesPerson;?></td>
					<td><a href="<?php echo site_url('people/view/'.$list['PersonID']);?>"><?php echo $list['SalePersonName'];?></a></td>
					<td>
					<select class="form-control"  name="sales-manager[]" onChange="assign_manager_saleperson(this.value,'<?php echo $list['PersonID'];?>')" >
				<option value=""></option>
				<?php if(isset($managerList) && is_array($managerList) && count($managerList)>0){
					foreach($managerList as $manager) {
					$selectedManager = '';
					if($manager['PersonID'] == $list['ManagerID'] ){
						$selectedManager = 'selected="selected"';
					}
					?>
					<option value="<?php echo $manager['PersonID'];?>" <?php echo $selectedManager;?>><?php echo $manager['ManagerName'];?></option>
					<?php }
				} ?>
				
				
				</select></td>
				<td>
				<?php if($list['EmployeeID']!="") {
					echo $list['ManagerName'];
				?>
				<?php } else { ?>
				<a href="javascript:void(0)" onclick="assign_manager(<?php echo $list['PersonID'];?>)">Assign </a>
				<?php } ?>
				</td>		
				</tr>
				<?php $countSalesPerson++; } ?>
				
				<?php  }else { ?>
				<tr><td colspan="5">No record(s) found.</td></tr>
				<?php } ?>				
				</tbody>
			</table>
		</div>
</div>
</div>
<div class="col-md-100">
            <div class="actionSection">
		<div class="borderHolder">
			<div class="borderRedRight"></div>
			<span class="glyphicon glyphicon-bell glyphiconCstm"></span>
		</div>
		<div class="actionName">
			<div class="left_feed"><h3>Activity Feed</h3></div>
			<div class="list-head clearfix right_feed col-md-40">
			<div class="feed-navigation pull-left">	
			<span class="activityDisplay">Show My Activity <input type="checkbox" name="show_my_activity" id="show_my_activity" onclick="show_my_activity(this)" value="No"></span>
			<div class="slctOption">
   <?php /*<select class="form-control" name="activity-list[]" id="activity-list" multiple="multiple">
		<?php if(isset($activity_type) && is_array($activity_type) && count($activity_type) > 0) {			
			foreach($activity_type as $type ){
				$seleted = 'selected="selected"';
				if($type['ID']==ACTIVITY_TYPE_PERSON_ADDED || $type['ID']==ACTIVITY_TYPE_PERSON_EDITED || $type['ID']==ACTIVITY_TYPE_PERSON_DELETED || $type['ID']==ACTIVITY_TYPE_VENDOR ){
					$seleted = '';
				}
if($type['ID']!=ACTIVITY_TYPE_MANAGER_PAYMENT)	{
				?>
					<option value="<?php echo $type['ID'];?>" <?php echo $seleted;?>><?php echo $type['Name'];?></option>
<?php } }			
		} ?>
	</select>*/?>
	<select class="form-control" name="user-list[]" id="user-list" multiple="multiple">
		<?php if(isset($company_users) && is_array($company_users) && count($company_users) > 0) {			
			foreach($company_users as $record ){
				$seleted = 'selected="selected"';
				?>
					<option value="<?php echo $record['ID'];?>" <?php echo $seleted;?>><?php echo $record['ProfileName'];?></option>
<?php }			
		} ?>
	</select>
	</div> 
</div>
</div> 
		</div>
		</div>
    <div class="feed-list">
    <div class="list-container activities-list">
	<div id="display-activity-list">
   <?php include(SITE_DOCUMENT_THEME_PATH.'/activity/activities.php');?>
   </div>
  </div>
  </div>
</div>
<!--Activity END-->
<div class="col-md-100 margin-top-10">
	<?php if(check_privileges('tasks')==true){ ?>
		<div class="actionSection">
			<div class="borderHolder">
				<div class="borderRedRight"></div>
				<span class="glyphicon glyphicon-tasks glyphiconCstm"></span>
			</div>
			<div class="actionName">
				<h3>TASKS</h3>
			</div>
			<div class="taskDetails">
				<h2>Assigning Tasks</h2>
				<div class="table-responsive cstmDashboardTable">
				<table class="table table-striped custab" >
					<thead><tr>
							<th width="15%">Assignee(s)</th>
							<th width="15%">Due Date </th>
							<th  width="20%">Name </th>
							<th  width="30%">Task Description </th>					
							<th  width="20%">Action </th>
						</tr>
					</thead>
					<tbody id="viewtasklist">
					<?php
					if(isset($taskList) && is_array($taskList) && count($taskList)>0){
						$taskNo = 1;
					foreach($taskList as $taskListRecord){ ?>
					<tr>
						<td><?php echo $taskListRecord['AssignToName'];?></td>
						<td><?php echo $taskListRecord['DueDate'];?></td>
						<td><?php echo $taskListRecord['Name'];?></td>
						<td><?php echo $taskListRecord['Description'];?></td>
						<td>
						<a  href="#"  onclick="edit_task_section('<?php echo $taskListRecord['TaskID'];?>')" id="row_modal_1"  class="open-AddDialog " data-id="<?php echo $taskListRecord['TaskID'];?>" data-toggle="modal" data-target="#myModal_1" title='Edit Task'>
						<i class="fa fa-edit table_ico yellow_ico"></i></a>
						<a href="#" onclick="return deleteTask(<?php echo $taskListRecord['TaskID'];?>);" title='Delete Task'><i class="fa fa-close table_ico red_ico"></i>
				</a>
				<a href="<?php echo site_url('dashboard/comment/'.$taskListRecord['TaskID']);?>" title="Write comment"><i class="fa fa-comment table_ico purple_ico"></i></a>
				</td>
					</tr>
					<?php $taskNo++;} }else { ?>
					<tr><td colspan="5">No new task now.</td></tr>
					<?php } ?>
					</tbody>
				</table>
				<a id="row_modal_1" href="#" class="open-AddDialog btn bluebtn btn-primary btn-xs pull-left" data-id="Salesperson" data-toggle="modal" data-target="#myModal_1"> Create New task</a>
				<div class="taskDetails">
				<h2>ASSIGNED TASKS</h2>
				<div class="table-responsive cstmDashboardTable">
				<table class="table table-striped custab" >
					<thead>
						<tr>
							<th width="30%">Task Name</th>
							<th width="55%">Task Description </th>
							<th  width="10%"> Assign By</th>
							<th  width="10%"> Comment</th>
						</tr>
					</thead>
					<tbody >
					<?php
					if(isset($AssignedtaskList) && is_array($AssignedtaskList) && count($AssignedtaskList)>0){
						$taskNo = 1;
					foreach($AssignedtaskList as $record){ ?>
					<tr>
						<td><?php echo $record['Name'];?></td>
						<td><?php echo $record['Description'];?></td>
						<td><?php echo $record['AssignByName'];?></td>
						<td><a href=""><a href="<?php echo site_url('dashboard/comment/'.$record['TaskID']);?>" title="Write comment">Comment</a></a></td>
					</tr>
					<?php $taskNo++;} }else { ?>
					<tr><td colspan="5">No new task now.</td></tr>
					<?php } ?>
					</tbody>
				</table>
			</div>
			</div>
			</div>
			</div>
		</div>
	<?php } ?>
</div>
<div class="col-md-100">
            <div class="actionSection">
		<div class="borderHolder">
			<div class="borderRedRight"></div>
			<span class="glyphicon glyphicon-time glyphiconCstm"></span>
		</div>
		<div class="actionName">
			<div class="left_feed"><h3>Top Sales Person</h3></div>
			<div class="list-head clearfix right_feed col-md-40">
			<div class="top-sales-duration-select-box">	
			<div class="slctOption">
			<select class="form-control" name="duration" id="duration" onchange="searchTopsalesPerson(this.value)">
			<option value="">Select Duration</option>
				<option value="day">Day</option>
				<option value="week">Week</option>
				<option value="month">Month</option>
				<option value="year">Year</option>
			</select>
	</div> 	
</div>
</div> 
		</div>
	</div>
    <div class="feed-list">
    <div class="list-container activities-list">
	<table class="table table-striped custab" >
				<thead>
					<tr>
						<th width="10%">S.No</th>
						<th width="30%">Sales Person Name</th>
						<th width="30%">Company </th>
						<th  width="30%"> Commission</th>
					
					</tr>
					</thead>
					<tbody id="view-top-sales-person-list">
						<?php
				if(isset($TopSalesPerson) && is_array($TopSalesPerson) && count($TopSalesPerson)>0){
					$SalesPerson = 1;
				foreach($TopSalesPerson as $record){ ?>
				<tr>
				<td><?php echo $SalesPerson;?></td>
					<td><?php echo $record['FirstName']." ".$record['LastName'];?></td>
					<td><?php echo $record['CompanyName'];?></td>
					<td>$<?php echo number_format($record['TotalSales'],2);?></td>
				
				</tr>
				<?php $SalesPerson++;} }else { ?>
				<tr><td colspan="5">No record(s) found.</td></tr>
				<?php } ?>
					</tbody>
					</table>
  </div>
  </div>
</div>
<?php /*<div class="col-md-100 margin-top-10">
	<div class="actionSection">
		<div class="borderHolder">
			<div class="borderRedRight"></div>
			<span class="glyphicon glyphicon-time glyphiconCstm"></span>
		</div>
		<div class="actionName">
			<h3>REQUIRED ACTIONS</h3>
		</div>
	</div>
		<div class="table-responsive cstmDashboardTable">
			<table class="table table-striped custab">
				<thead>
					<tr>
						<th>Email</th>
						<th>First Name</th>
						<th>Last Name</th>
					</tr>
				</thead>
				<tbody>
				<tr>
					<td><?php if($UserDetail[0]['UserEmail']!=''){echo $UserDetail[0]['UserEmail'];	}else{ ?>
					<a class="btn blackbtn btn-action" href="<?php echo site_url('profile');?>">Update</a>
					<?php } ?></td>
					<td><?php if($UserDetail[0]['FirstName']!=''){echo $UserDetail[0]['FirstName'];	}else{ ?>
					<a class="btn blackbtn btn-action" href="<?php echo site_url('profile');?>">Update</a>
					<?php } ?></td>
					<td><?php if($UserDetail[0]['LastName']!=''){echo $UserDetail[0]['LastName'];}else{?>
					<a class="cstmSelctnHover" href="<?php echo site_url('profile');?>">Update</a>
					<?php } ?></td>
				</tr>
				</tbody>
			</table>
		</div>
</div>*/?>
<?php /*<div class="col-md-100 margin-top-10">
	<div class="actionSection">
		<div class="borderHolder">
			<div class="borderRedRight"></div>
			<span class="glyphicon glyphicon-thumbs-up glyphiconCstm"></span>
		</div>
		<div class="actionName">
			<h3>RECOMMENDED ACTIONS</h3>
		</div>
	</div>
		<div class="table-responsive cstmRecomndTable">
			<table class="table table-striped custab">
				<thead>
					<tr>
						<th>Friends</th>
						<th>Profile</th>
						<th>Business Card</th>
						<th>Suggest</th>
						<th>Business or Pro User</th>
					</tr>
				</thead>
				<tbody>
				<tr>
					<td><a href="#" class="cstmSelctnHover"><span class="glyphicon glyphicon-envelope"></span> Messages</a></td>
					<td><a href="<?php echo site_url('profile');?>" class="cstmSelctnHover"><span class="glyphicon glyphicon-envelope"></span> Full</a></td>
					<td><a href="<?php echo site_url('cards/add');?>" class="cstmSelctnHover"><span class="glyphicon glyphicon-envelope"></span> Create</a></td>
					<td rowspan="4" width="18%;"><p class="messgeSkls"><a href="<?php echo site_url('cards');?>" class="cstmSelctnHover">Business cards with similar skills or profiles</a></p></td>
					<td><a href="<?php echo site_url('subscriptions');?>" class="cstmSelctnHover"><span class="glyphicon glyphicons-sort"></span> Features</a></td>
				</tr>
				<tr>
					<td><a href="<?php echo site_url('activity/request');?>" class="cstmSelctnHover"><span class="glyphicon glyphicon-star"></span> Activity</a></td>
					<td><a href="<?php echo site_url('profile');?>" class="cstmSelctnHover"><span class="glyphicon glyphicon-edit"></span> Updates</a></td>
					<td><a href="<?php echo site_url('cards/view');?>" class="cstmSelctnHover"><span class="glyphicon glyphicon-folder-open"></span> Views</a></td>
					<td><a href="<?php echo site_url('subscriptions');?>" class="cstmSelctnHover"><span class="glyphicon glyphicon-tags"></span> Pricing</a></td>
				</tr>
				<tr></tr>
				<tr>
					<td><a href="<?php echo site_url('activity/request');?>" class="cstmSelctnHover"><span class="glyphicon glyphicon-envelope"></span> Handshakes</a></td>
					<td><a href="#" class="cstmSelctnHover"> &nbsp;</a></td>
					<td><a href="<?php echo site_url('cards');?>" class="cstmSelctnHover"><span class="glyphicon glyphicon-plus"></span> Add</a></td>
					<td><a href="#" class="cstmSelctnHover">&nbsp;</a></td>
				</tr>
				</tbody>
			</table>
		</div>		
</div>*/?>
</div></div>
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/docs/js/jquery-2.1.3.min.js"></script>
<?php /*<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/jquery.dataTables.min.js"></script>
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/css/jquery.dataTables.min.css">*/?>

<!-- <script type="text/javascript" src="<?php //echo SITE_THEME;?>default/assets/docs/js/bootstrap-3.3.2.min.js"></script> -->

<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/dist/css/bootstrap-multiselect.css" type="text/css">
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/dist/js/bootstrap-multiselect.js"></script>
<?php include 'create-new-task.php';?>
<script type="text/javascript">
function ajaxindicatorstart(text){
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
	$(document).on('click', '.heading-announcement .clickable ', function(e){
    var $this = $(this);
	if(!$this.hasClass('panel-collapsed')) {
		$this.parents('.announcement-panel').find('.announcement-body').slideUp();
		$this.addClass('panel-collapsed');
		$this.find('i').removeClass('glyphicon glyphicon-plus').addClass('glyphicon glyphicon-minus');
	} else {
		$this.parents('.announcement-panel').find('.announcement-body').slideDown();
		$this.removeClass('panel-collapsed');
		$this.find('i').removeClass('glyphicon glyphicon-minus').addClass('glyphicon glyphicon-plus');
	}
})
   $(document).ready(function() {
   $("#sortable-assign-sales-person").click(function(){
    var o = $(this).hasClass('asc') ? 'desc' : 'asc';
    $('#sortable-assign-sales-person').removeClass('asc').removeClass('desc');
    $(this).addClass(o);
		// Loader Start
			jQuery(document).ajaxStart(function () {
			//show ajax indicator
				ajaxindicatorstart('loading data.. please wait..');
			}).ajaxStop(function () {
			//hide ajax indicator
				ajaxindicatorstop();
			});
			$.ajax({    type: "POST",
          				url:  "<?php echo site_url('dashboard/assigned_lead_data');?>",
          				data: {SortingOrder:o},
          				success: function(resp){
								//window.location.reload();
								
								$("#AssignedLeadsData").html(resp);
						}
          		});
});
 $("#sortable-manager-sales-person").click(function(){
    var o = $(this).hasClass('asc') ? 'desc' : 'asc';
    $('#sortable-manager-sales-person').removeClass('asc').removeClass('desc');
    $(this).addClass(o);
		// Loader Start
			jQuery(document).ajaxStart(function () {
			//show ajax indicator
				ajaxindicatorstart('loading data.. please wait..');
			}).ajaxStop(function () {
			//hide ajax indicator
				ajaxindicatorstop();
			});
			$.ajax({    type: "POST",
          				url:  "<?php echo site_url('dashboard/assigned_manager_data');?>",
          				data: {SortingOrder:o},
          				success: function(resp){
								//window.location.reload();
								$("#assigned_sales_person_list").html(resp);
						}
          		});
});
 
	  /*var t = $('#assigned_sales_person_list-table').DataTable( {
	    "paging":   false,
        "ordering": true,
		"searching": false,
        "info":     false,
		"aoColumns": [
  { "bSortable": false },  
  null,
  { "bSortable": false },
  { "bSortable": false },
  ]
    } );
 
    t.on( 'order.dt search.dt', function () {
        t.column(0, {}).nodes().each( function (cell, i) {
            cell.innerHTML = i+1;
        } );
    } ).draw();*/
		
		/*$('#person-assigned-lead-table').DataTable( {
		  "paging":   false,
        "ordering": true,
		"searching": false,
        "info":     false,
		 "aoColumns": [
  { "bSortable": false },  
  null,
  { "bSortable": false },
  { "bSortable": false },
  ]
		} );*/
    $('#activity-list').multiselect({
		selectAllText: ' All Activities',		
		includeSelectAllOption: true,
		 nSelectedText: 'selected',
         buttonClass: '',     
      buttonText: function(options) {
		if(options.length === 29){
                     return ' All Activities' ;
        }
        else if (options.length == 0) {
          return 'None selected ';
        }
        else if (options.length > 1) {
          return options.length + ' selected ';
        }
        else {
          var selected = '';
          options.each(function() {
            selected += $(this).text() + ', ';
          });
          return selected.substr(0, selected.length -2) + ' ';
        }
      },
      onChange: function(element, checked) {
		  if( $('#activity-list :selected').length > 0){
			//build an array of selected values
			var selectednumbers = [];
			$('#activity-list :selected').each(function(i, selected) {
				selectednumbers[i] = $(selected).val();
			});
			// Loader Start
			jQuery(document).ajaxStart(function () {
			//show ajax indicator
				ajaxindicatorstart('loading data.. please wait..');
			}).ajaxStop(function () {
			//hide ajax indicator
				ajaxindicatorstop();
			});
			var SearchWithUserID = 'No';
		if($("#show_my_activity").is(':checked')){	
			SearchWithUserID = 'Yes';
		}
		//post data to handler script. note the JSON.stringify call
			$.ajax({
				url: '<?php echo site_url('dashboard/getCompanyactivityList');?>',
				data: {'ActivityIds':selectednumbers,'Limit':'Yes','SearchWithUserID':SearchWithUserID},
				type: 'POST',
				success: function(data) {
					$("#display-activity-list").html(data);
				}
			});
		}else {
			var SearchWithUserID = 'No';
		if($("#show_my_activity").is(':checked')){	
			SearchWithUserID = 'Yes';
		}
			var nonselected = [];		
				nonselected[0] = "-1";
			$.ajax({
				url: '<?php echo site_url('dashboard/getCompanyactivityList');?>',
				data: {'ActivityIds':nonselected,'Limit':'Yes','SearchWithUserID':SearchWithUserID},
				type: 'POST',
				success: function(data) {
					$("#display-activity-list").html(data);
				}
			});
		}
      }
    });
	// Search for User
	$('#user-list').multiselect({
		selectAllText: ' All User',
		includeSelectAllOption: true,
		 nSelectedText: 'selected',
         buttonClass: '',     
      buttonText: function(options) {
		if(options.length === 29){
                     return ' All User' ;
        }
        else if (options.length == 0) {
          return 'None selected ';
        }
        else if (options.length > 1) {
          return options.length + ' selected ';
        }
        else {
          var selected = '';
          options.each(function() {
            selected += $(this).text() + ', ';
          });
          return selected.substr(0, selected.length -2) + ' ';
        }
      },
      onChange: function(element, checked) {
		  if( $('#user-list :selected').length > 0){
			//build an array of selected values
			var selectednumbers = [];
			$('#user-list :selected').each(function(i, selected) {
				selectednumbers[i] = $(selected).val();
			});
			var selectedActivity = [];
			$('#activity-list :selected').each(function(i, selectedAc) {
				selectedActivity[i] = $(selectedAc).val();
			});
			// Loader Start
			jQuery(document).ajaxStart(function () {			
				ajaxindicatorstart('loading data.. please wait..');
			}).ajaxStop(function () {
				ajaxindicatorstop();
			});
			//Loader End
			var SearchWithUserID = 'No';
			if($("#show_my_activity").is(':checked')){	
				SearchWithUserID = 'Yes';
			}	
			//post data to handler script. note the JSON.stringify call
			$.ajax({
				url: '<?php echo site_url('dashboard/getCompanyactivityList');?>',
				data: {'ActivityIds':selectedActivity,'UserIds':selectednumbers,'Limit':'Yes','SearchWithUserID':SearchWithUserID},
				type: 'POST',
				success: function(data) {
					$("#display-activity-list").html(data);
				}
			});
		}else {
			var selectedActivity = [];
			$('#activity-list :selected').each(function(i, selectedAc) {
				selectedActivity[i] = $(selectedAc).val();
			});
			var SearchWithUserID = 'No';
			if($("#show_my_activity").is(':checked')){	
				SearchWithUserID = 'Yes';
			}
			var nonselected = [];		
				nonselected[0] = "-1";
			$.ajax({
				url: '<?php echo site_url('dashboard/getCompanyactivityList');?>',
				data: {'ActivityIds':selectedActivity,'UserIds':nonselected,'Limit':'Yes','SearchWithUserID':SearchWithUserID},
				type: 'POST',
				success: function(data) {
					$("#display-activity-list").html(data);
				}
			});
		}
      }
    });
  });
</script>