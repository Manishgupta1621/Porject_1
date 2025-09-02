<div class="container charge-account-pg">
<h2 class="balance_sheet_title">Charge <span>Accounts</span></h2>
<div id="table-container">
  <div class="panel-group" id="accordion">
    <div class="panel panel-default">
      <div class="panel-heading"><a data-toggle="collapse" data-parent="#accordion" href="#collapse1">Vendors</a></div>
      <div id="collapse1" class="panel-collapse collapse in">
        <div class="panel-body">
        	 <div class="row_bg_viewjob">
				  <div class="col-xs-33 col-md-34 mob_th_view text-left">Name</div>
				  <div class="col-xs-33 col-md-32 mob_th_view text-center">Details</div>
				  <div class="col-xs-33 col-md-34 mob_th_view text-right">Balance</div>
			</div>
       		<div class="materialPaymentViewBody">
       		 <div class="panel-content-inn">
			   <div class="row">
				  <div class="col-xs-33 col-md-34 mob_th_view text-left">Lowes by Mall</div>
				  <div class="col-xs-33 col-md-32 mob_th_view text-center">email@email.com</div>
			   </div>
				 <div class="row">
					  <div class="col-xs-33 col-md-34 mob_th_view text-left">Eastland Store</div>
					  <div class="col-xs-33 col-md-32 mob_th_view text-center">(325)-692-2727</div>
					  <div class="col-xs-33 col-md-34 mob_th_view text-right"><b>$ 462,239.67</b></div>
				 </div>
				</div>
			  <div class="panel-content-inn">
			   <div class="row">
				  <div class="col-xs-33 col-md-34 mob_th_view text-left">Lowes by Mall</div>
				  <div class="col-xs-33 col-md-32 mob_th_view text-center">email@email.com</div>
			   </div>
				 <div class="row">
					  <div class="col-xs-33 col-md-34 mob_th_view text-left">Eastland Store</div>
					  <div class="col-xs-33 col-md-32 mob_th_view text-center">(325)-692-2727</div>
					  <div class="col-xs-33 col-md-34 mob_th_view text-right"><b>$ 462,239.67</b></div>
				 </div>
				</div>
			  </div>
			</div>
        </div>
     
    </div>
    <div class="panel panel-default">
      <div class="panel-heading"><a data-toggle="collapse" data-parent="#accordion" href="#collapse2">Sales Managers</a></div>
      <div id="collapse2" class="panel-collapse collapse">
        <div class="panel-body">
        	<div class="row_bg_viewjob">
				  <div class="col-xs-33 col-md-34 mob_th_view text-left">Name</div>
				  <div class="col-xs-33 col-md-32 mob_th_view text-center">Details</div>
				  <div class="col-xs-33 col-md-34 mob_th_view text-right">Balance</div>
			</div>
        	<div class="materialPaymentViewBody">
       		 <div class="panel-content-inn">
			   <div class="row">
				  <div class="col-xs-33 col-md-34 mob_th_view text-left">Lowes by Mall</div>
				  <div class="col-xs-33 col-md-32 mob_th_view text-center">email@email.com</div>
			   </div>
				 <div class="row">
					  <div class="col-xs-33 col-md-34 mob_th_view text-left">Eastland Store</div>
					  <div class="col-xs-33 col-md-32 mob_th_view text-center">(325)-692-2727</div>
					  <div class="col-xs-33 col-md-34 mob_th_view text-right"><b>$ 462,239.67</b></div>
				 </div>
				</div>
			  <div class="panel-content-inn">
			   <div class="row">
				  <div class="col-xs-33 col-md-34 mob_th_view text-left">Lowes by Mall</div>
				  <div class="col-xs-33 col-md-32 mob_th_view text-center">email@email.com</div>
			   </div>
				 <div class="row">
					  <div class="col-xs-33 col-md-34 mob_th_view text-left">Eastland Store</div>
					  <div class="col-xs-33 col-md-32 mob_th_view text-center">(325)-692-2727</div>
					  <div class="col-xs-33 col-md-34 mob_th_view text-right"><b>$ 462,239.67</b></div>
				 </div>
				</div>
			  </div>
        </div>
      </div>
    </div>
    
  </div> 
	</div>

</div>




<div class="finance_page chart_row_finance">  
								
	<h2 class="balance_sheet_title">Charge <span>Accounts</span></h2>
	
	<ul class="nav nav-tabs" style="padding-top:30px">
		<li class="active"><a data-toggle="tab" href="#vendors">Vendor</a></li>
		
		<?php
			foreach($CompanyRole as $comRole) {
				
				$value = strtolower(str_replace(" ","_",$comRole['Name']));
				echo '<li><a data-toggle="tab" href="#'.strtolower(str_replace(' ','_',$comRole['Label'])).'">'.$comRole['Label'].'</a></li>';
				
			}
			
		?>
		<li><a data-toggle="tab" href="#clients">Client</a></li>
		<li><a data-toggle="tab" href="#peoples">People</a></li>
		<!--<li><a data-toggle="tab" href="#manager">Manager</a></li>
			<li><a data-toggle="tab" href="#sub_contractor">Sub Contractor</a></li>
			<li><a data-toggle="tab" href="#insurance_adjuster">Insurance Adjuster</a></li>
		<li><a data-toggle="tab" href="#owner">Owner</a></li>-->
	</ul>
	
	<div class="tab-content newchartTab charge-account-table">
		<div id="clients" class="tab-pane fade">
			<div class="common_table finance_page new_row_finance hidden-xs">
				<div class="col-md-34 col-xs-20"><a href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=name&sortorder='.$sortOrderName);?>" title="Click to Sort By Name" class="jc_black_link" > Name
				</a>
				</div>
				<div class="col-md-22 col-xs-20"><a class="jc_black_link" href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=emailaddress&sortorder='.$sortOrderEmailAddress);?>" title="Click to Sort By Email Address">Email Address</a>
				</div>
				<div class="col-md-22 col-xs-20">Balance</div>
				<div class="col-md-22 col-xs-20">
					<a class="jc_black_link"  href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=phone&sortorder='.$sortOrderNumber);?>" title="Click to Sort By Number">Phone #
						
						<?php if($sortOrderNumber=='asc' &&  $showCursorNumber=='on') { ?>
							
							<i class="fa fa-sort-asc text-right"></i>
							
							<?php } elseif($sortOrderNumber=='desc' &&  $showCursorNumber=='on') { ?>
							
							<i class="fa fa-caret-up"></i>
							
						<?php } ?>
						
					</a>
				</div>
			</div>
			
			<?php
				$tr = 0;
				if(check_privileges('people')==true){
					if(isset($clientRecords) && $clientRecords!="") { 
						foreach($clientRecords as $record){
							$People_type = $record['company_role'];
							$emailaddress=$record['EmailAddress'];
							if($record["accountbalcnce"]>0){
							?>
							<div class="finance_page new_row_finance_sec" onclick="rowlink('<?php echo site_url('payments/index?entityid='.$record['EntityID'].'&entity=client');?>')" style="cursor:pointer">  
								<div class="col-md-20 col-xs-100" onclick="selectRow('<?php echo $record['PersonID'] ?>')" 
								id="<?php echo $record['PersonID'] ?>"><a href="<?php echo site_url('payments/index?entityid='.$record['EntityID'].'&entity=client');?>"> <?php echo $record['FirstName'].' '.$record['LastName'];?></a>
								</div>
								<div class="col-md-20 col-xs-50" id="<?php echo $record['PersonID'] ?>"><?php echo $emailaddress; ?></div>
								<div class="col-md-20 col-xs-50" >$<?php echo number_format($record["accountbalcnce"],2); ?></div>
								<div class="col-md-20 col-xs-20" id="<?php echo $record['PersonID'] ?>" class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')"><?php  if($record['Number']!=""){
									if($record['AreaCode']!=""){
										echo '('.$record['AreaCode'].')-';
									}
									echo $record['Number'];
								}?>
								</div>
								<div class="col-md-20 col-xs-20">
									
									<input type="hidden" name="PeopleUserID_<?php echo $record['PersonID']?>" id="PeopleUserID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleUserID']?>" >
									
									<input type="hidden" id="PeopleID_<?php echo $record['PersonID']?>"  name="PeopleID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleID']?>" >
									
								</div>
								
							</div>	
							<?php 
							}
							//$tr++;
						} 
						
					}else { ?>
					<div class="col-md-100 no_data_found" style="text-align:center">
						No Records found in database 
					</div>
					
				<?php } } else { ?>
				<div class="no_data_found col-md-100" style="text-align:center">
					You have not permission to access of people list. 
				</div>
				
			<?php } ?>
			
			
		</div>
		<div id="vendors" class="tab-pane fade in active">
			<table class="table zredstyle table-bordered table-striped nomar mobiletable desktop_table" id="vendorpagetop_charge">
				<thead>
					<tr class="txtalighright">
						<th width="20%" style="min-width:130px;"><a href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=name&sortorder='.$sortOrderName);?>" title="Click to Sort By Name" class="jc_black_link" > Name
						</a></th>
						<th width="10%" style="min-width:120px;">Nick Name </th>
						<th width="10%" style="min-width:130px;"><a class="jc_black_link" href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=emailaddress&sortorder='.$sortOrderEmailAddress);?>" title="Click to Sort By Email Address">Email Address</a></th>
						<th width="10%" style="min-width:120px;">Balance </th>
						<th width="10%" style="min-width:130px;"><a class="jc_black_link"  href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=phone&sortorder='.$sortOrderNumber);?>" title="Click to Sort By Number">Phone #
							
							<?php if($sortOrderNumber=='asc' &&  $showCursorNumber=='on') { ?>
								
								<i class="fa fa-sort-asc text-right"></i>
								
								<?php } elseif($sortOrderNumber=='desc' &&  $showCursorNumber=='on') { ?>
								
								<i class="fa fa-caret-up"></i>
								
							<?php } ?>
							
						</a></th>
						
					</tr>
					
				</thead>
				
				<tbody>
					
					<?php
						if(check_privileges('people')==true){
							if(isset($vendorRecords) && $vendorRecords!="") { 
								foreach($vendorRecords as $record){
									$People_type = $record['company_role'];
									$emailaddress=$record['EmailAddress'];
									if($record["accountbalcnce"]>0){
									?>
									<tr onclick="rowlink('<?php echo site_url('payments/index?entityid='.$record['EntityID'].'&entity=client');?>')" style="cursor:pointer">
										<td scope="row" onclick="selectRow('<?php echo $record['PersonID'] ?>')" 
										id="<?php echo $record['PersonID'] ?>"><a href="<?php echo site_url('payments/index?entityid='.$record['EntityID'].'&entity=vendor');?>"> <?php echo $record['Name'];?></a></td>
										<td class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><a class="nocolor" href="#" data-toggle="tooltip" title="<?php echo $record['NickName'];?>"> <?php echo $record['NickName'];?></a></td>
										<td scope="row" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><?php echo $emailaddress; ?></td>
										<td scope="row" >$<?php echo number_format($record["accountbalcnce"],2); ?></td>
										
										
										<td id="<?php echo $record['PersonID'] ?>" class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')"><?php  if($record['Number']!=""){
											if($record['AreaCode']!=""){
												echo '('.$record['AreaCode'].')-';
											}
											echo $record['Number'];
										}?></td>
										
										
										<input type="hidden" name="PeopleUserID_<?php echo $record['PersonID']?>" id="PeopleUserID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleUserID']?>" >
										
										<input type="hidden" id="PeopleID_<?php echo $record['PersonID']?>"  name="PeopleID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleID']?>" >
										
									</tr>
									
								<?php }} }else { ?>
								
								<tr class="no_data_found">
									
									<td class="text-success" colspan="10" align="center" style="text-align:center">No Records found in database </td>
									
								</tr>
								
						<?php } } else { ?>
						
						<tr class="no_data_found">
							
							<td class="text-success" colspan="11" align="center" style="text-align:center">You have not permission to access of people list. </td>
							
						</tr>
						
					<?php } ?>
					
				</tbody>
				
			</table>
			
			
		</div>
		<?php ############################# sales person ############### ?>
		<div id="sales_person" class="tab-pane fade">
			
			<table class="table zredstyle table-bordered table-striped nomar mobiletable desktop_table" id="vendorpagetop_charge">
				<thead>
					<tr class="txtalighright">
						<th width="20%" style="min-width:130px;"><a href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=name&sortorder='.$sortOrderName);?>" title="Click to Sort By Name" class="jc_black_link" > Name
						</a></th>
						<th width="10%" style="min-width:130px;"><a class="jc_black_link" href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=emailaddress&sortorder='.$sortOrderEmailAddress);?>" title="Click to Sort By Email Address">Email Address</a></th>
						
						<th width="10%" style="min-width:120px;">Type </th>
						<th width="10%" style="min-width:120px;">Balance </th>
						<th width="10%" style="min-width:130px;"><a class="jc_black_link"  href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=phone&sortorder='.$sortOrderNumber);?>" title="Click to Sort By Number">Phone #
							
							<?php if($sortOrderNumber=='asc' &&  $showCursorNumber=='on') { ?>
								
								<i class="fa fa-sort-asc text-right"></i>
								
								<?php } elseif($sortOrderNumber=='desc' &&  $showCursorNumber=='on') { ?>
								
								<i class="fa fa-caret-up"></i>
								
							<?php } ?>
							
						</a></th>
						
					</tr>
					
				</thead>
				
				<tbody>
					
					<?php
						if(check_privileges('people')==true){
							if(isset($salespersonREC) && $salespersonREC!="") { 
								foreach($salespersonREC as $record){
									$People_type = $record['company_role'];
									$emailaddress=$record['EmailAddress'];
									if($record["accountbalcnce"]>0){
									?>
									<tr onclick="rowlink('<?php echo site_url('payments/index?entityid='.$record['EntityID'].'&entity=sales');?>')" style="cursor:pointer">
										<td scope="row" onclick="selectRow('<?php echo $record['PersonID'] ?>')" 
										id="<?php echo $record['PersonID'] ?>"><a href="<?php echo site_url('payments/index?entityid='.$record['EntityID'].'&entity=sales');?>"> <?php echo $record['FirstName'].' '.$record['LastName'];?></a></td>
										<td scope="row" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><?php echo $emailaddress; ?></td>
										
										<td class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><a class="nocolor" href="#" data-toggle="tooltip" title="<?php echo $record['AssignedCompanyRole'];?>"> <?php echo $People_type; ?> </a></td>
										<td scope="row" >$<?php echo number_format($record["accountbalcnce"],2); ?></td>
										<td id="<?php echo $record['PersonID'] ?>" class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')"><?php  if($record['Number']!=""){
											if($record['AreaCode']!=""){
												echo '('.$record['AreaCode'].')-';
											}
											echo $record['Number'];
										}?></td>
										
										
										<input type="hidden" name="PeopleUserID_<?php echo $record['PersonID']?>" id="PeopleUserID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleUserID']?>" >
										
										<input type="hidden" id="PeopleID_<?php echo $record['PersonID']?>"  name="PeopleID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleID']?>" >
										
									</tr>
									
								<?php }} }else { ?>
								
								<tr class="no_data_found">
									
									<td class="text-success" colspan="10" align="center" style="text-align:center">No Records found in database </td>
									
								</tr>
								
						<?php } } else { ?>
						
						<tr class="no_data_found">
							
							<td class="text-success" colspan="11" align="center" style="text-align:center">You have not permission to access of people list. </td>
							
						</tr>
						
					<?php } ?>
					
				</tbody>
				
			</table>
			
		</div>
		
		<div id="manager" class="tab-pane fade">
			<table class="table zredstyle table-bordered table-striped nomar mobiletable desktop_table" id="vendorpagetop_charge">
				<thead>
					<tr class="txtalighright">
						<th width="20%" style="min-width:130px;"><a href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=name&sortorder='.$sortOrderName);?>" title="Click to Sort By Name" class="jc_black_link" > Name
						</a></th>
						<th width="10%" style="min-width:130px;"><a class="jc_black_link" href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=emailaddress&sortorder='.$sortOrderEmailAddress);?>" title="Click to Sort By Email Address">Email Address</a></th>
						
						<th width="10%" style="min-width:120px;">Type </th>
						<th width="10%" style="min-width:120px;">Balance </th>
						<th width="10%" style="min-width:130px;"><a class="jc_black_link"  href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=phone&sortorder='.$sortOrderNumber);?>" title="Click to Sort By Number">Phone #
							
							<?php if($sortOrderNumber=='asc' &&  $showCursorNumber=='on') { ?>
								
								<i class="fa fa-sort-asc text-right"></i>
								
								<?php } elseif($sortOrderNumber=='desc' &&  $showCursorNumber=='on') { ?>
								
								<i class="fa fa-caret-up"></i>
								
							<?php } ?>
							
						</a></th>
						
					</tr>
					
				</thead>
				
				<tbody>
					
					<?php
						if(check_privileges('people')==true){
							if(isset($managerREC) && $managerREC!="") { 
								foreach($managerREC as $record){
									$People_type = $record['company_role'];
									$emailaddress=$record['EmailAddress'];
									if($record["accountbalcnce"]>0){
									?>
									<tr onclick="rowlink('<?php echo site_url('payments/index?entityid='.$record['EntityID'].'&entity=manager');?>')" style="cursor:pointer">
										<td scope="row" onclick="selectRow('<?php echo $record['PersonID'] ?>')" 
										id="<?php echo $record['PersonID'] ?>"><a href="<?php echo site_url('payments/index?entityid='.$record['EntityID'].'&entity=manager');?>"> <?php echo $record['FirstName'].' '.$record['LastName'];?></a></td>
										<td scope="row" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><?php echo $emailaddress; ?></td>
										
										<td class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><a class="nocolor" href="#" data-toggle="tooltip" title="<?php echo $record['AssignedCompanyRole'];?>"> <?php echo $People_type; ?> </a></td>
										<td scope="row" >$<?php echo number_format($record["accountbalcnce"],2); ?></td>
										<td id="<?php echo $record['PersonID'] ?>" class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')"><?php  if($record['Number']!=""){
											if($record['AreaCode']!=""){
												echo '('.$record['AreaCode'].')-';
											}
											echo $record['Number'];
										}?></td>
										
										
										<input type="hidden" name="PeopleUserID_<?php echo $record['PersonID']?>" id="PeopleUserID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleUserID']?>" >
										
										<input type="hidden" id="PeopleID_<?php echo $record['PersonID']?>"  name="PeopleID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleID']?>" >
										
									</tr>
									
								<?php } }}else { ?>
								
								<tr class="no_data_found">
									
									<td class="text-success" colspan="10" align="center" style="text-align:center">No Records found in database </td>
									
								</tr>
								
						<?php } } else { ?>
						
						<tr class="no_data_found">
							
							<td class="text-success" colspan="11" align="center" style="text-align:center">You have not permission to access of people list. </td>
							
						</tr>
						
					<?php } ?>
					
				</tbody>
				
			</table>
			
			
		</div>
		
		<div id="sub_contractor" class="tab-pane fade">
			<table class="table zredstyle table-bordered table-striped nomar mobiletable desktop_table" id="vendorpagetop_charge">
				<thead>
					<tr class="txtalighright">
						<th width="20%" style="min-width:130px;"><a href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=name&sortorder='.$sortOrderName);?>" title="Click to Sort By Name" class="jc_black_link" > Name
						</a></th>
						<th width="10%" style="min-width:130px;"><a class="jc_black_link" href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=emailaddress&sortorder='.$sortOrderEmailAddress);?>" title="Click to Sort By Email Address">Email Address</a></th>
						
						<th width="10%" style="min-width:120px;">Type </th>
						<th width="10%" style="min-width:120px;">Balance </th>
						<th width="10%" style="min-width:130px;"><a class="jc_black_link"  href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=phone&sortorder='.$sortOrderNumber);?>" title="Click to Sort By Number">Phone #
							
							<?php if($sortOrderNumber=='asc' &&  $showCursorNumber=='on') { ?>
								
								<i class="fa fa-sort-asc text-right"></i>
								
								<?php } elseif($sortOrderNumber=='desc' &&  $showCursorNumber=='on') { ?>
								
								<i class="fa fa-caret-up"></i>
								
							<?php } ?>
							
						</a></th>
						
					</tr>
					
				</thead>
				
				<tbody>
					
					<?php
						if(check_privileges('people')==true){
							if(isset($subcontractorREC) && $subcontractorREC!="") { 
								foreach($subcontractorREC as $record){
									$People_type = $record['company_role'];
									$emailaddress=$record['EmailAddress'];
									if($record["accountbalcnce"]>0){
									?>
									<tr onclick="rowlink('<?php echo site_url('payments/index?entityid='.$record['EntityID'].'&entity=subcontract');?>')" style="cursor:pointer">
										<td scope="row" onclick="selectRow('<?php echo $record['PersonID'] ?>')" 
										id="<?php echo $record['PersonID'] ?>"><a href="<?php echo site_url('payments/index?entityid='.$record['EntityID'].'&entity=subcontract');?>"> <?php echo $record['FirstName'].' '.$record['LastName'];?></a></td>
										<td scope="row" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><?php echo $emailaddress; ?></td>
										
										<td class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><a class="nocolor" href="#" data-toggle="tooltip" title="<?php echo $record['AssignedCompanyRole'];?>"> <?php echo $People_type; ?> </a></td>
										<td scope="row" >$<?php echo number_format($record["accountbalcnce"],2); ?></td>
										<td id="<?php echo $record['PersonID'] ?>" class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')"><?php  if($record['Number']!=""){
											if($record['AreaCode']!=""){
												echo '('.$record['AreaCode'].')-';
											}
											echo $record['Number'];
										}?></td>
										
										
										<input type="hidden" name="PeopleUserID_<?php echo $record['PersonID']?>" id="PeopleUserID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleUserID']?>" >
										
										<input type="hidden" id="PeopleID_<?php echo $record['PersonID']?>"  name="PeopleID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleID']?>" >
										
									</tr>
									
								<?php } }}else { ?>
								
								<tr class="no_data_found">
									
									<td class="text-success" colspan="10" align="center" style="text-align:center">No Records found in database </td>
									
								</tr>
								
						<?php } } else { ?>
						
						<tr class="no_data_found">
							
							<td class="text-success" colspan="11" align="center" style="text-align:center">You have not permission to access of people list. </td>
							
						</tr>
						
					<?php } ?>
					
				</tbody>
				
			</table>
			
			
		</div>
		
		<div id="insurance_adjuster" class="tab-pane fade">
			<table class="table zredstyle table-bordered table-striped nomar mobiletable desktop_table" id="vendorpagetop_charge">
				<thead>
					<tr class="txtalighright">
						<th width="20%" style="min-width:130px;"><a href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=name&sortorder='.$sortOrderName);?>" title="Click to Sort By Name" class="jc_black_link" > Name
						</a></th>
						<th width="10%" style="min-width:130px;"><a class="jc_black_link" href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=emailaddress&sortorder='.$sortOrderEmailAddress);?>" title="Click to Sort By Email Address">Email Address</a></th>
						
						<th width="10%" style="min-width:120px;">Type </th>
						<th width="10%" style="min-width:120px;">Balance </th>
						<th width="10%" style="min-width:130px;"><a class="jc_black_link"  href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=phone&sortorder='.$sortOrderNumber);?>" title="Click to Sort By Number">Phone #
							
							<?php if($sortOrderNumber=='asc' &&  $showCursorNumber=='on') { ?>
								
								<i class="fa fa-sort-asc text-right"></i>
								
								<?php } elseif($sortOrderNumber=='desc' &&  $showCursorNumber=='on') { ?>
								
								<i class="fa fa-caret-up"></i>
								
							<?php } ?>
							
						</a></th>
						
					</tr>
					
				</thead>
				
				<tbody>
					
					<?php
						if(check_privileges('people')==true){
							if(isset($insuranceadjusterREC) && $insuranceadjusterREC!="") { 
								foreach($insuranceadjusterREC as $record){
									$People_type = $record['company_role'];
									$emailaddress=$record['EmailAddress'];
									if($record["accountbalcnce"]>0){
									?>
									<tr onclick="rowlink('<?php echo site_url('payments/index?entityid='.$record['EntityID'].'&entity=insurance');?>')" style="cursor:pointer">
										<td scope="row" onclick="selectRow('<?php echo $record['PersonID'] ?>')" 
										id="<?php echo $record['PersonID'] ?>"><a href="<?php echo site_url('payments/index?entityid='.$record['EntityID'].'&entity=insurance');?>"> <?php echo $record['FirstName'].' '.$record['LastName'];?></a></td>
										<td scope="row" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><?php echo $emailaddress; ?></td>
										
										<td class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><a class="nocolor" href="#" data-toggle="tooltip" title="<?php echo $record['AssignedCompanyRole'];?>"> <?php echo $People_type; ?> </a></td>
										<td scope="row" >$<?php echo number_format($record["accountbalcnce"],2); ?></td>
										<td id="<?php echo $record['PersonID'] ?>" class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')"><?php  if($record['Number']!=""){
											if($record['AreaCode']!=""){
												echo '('.$record['AreaCode'].')-';
											}
											echo $record['Number'];
										}?></td>
										
										
										<input type="hidden" name="PeopleUserID_<?php echo $record['PersonID']?>" id="PeopleUserID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleUserID']?>" >
										
										<input type="hidden" id="PeopleID_<?php echo $record['PersonID']?>"  name="PeopleID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleID']?>" >
										
									</tr>
									
								<?php }} }else { ?>
								
								<tr class="no_data_found">
									
									<td class="text-success" colspan="10" align="center" style="text-align:center">No Records found in database </td>
									
								</tr>
								
						<?php } } else { ?>
						
						<tr class="no_data_found">
							
							<td class="text-success" colspan="11" align="center" style="text-align:center">You have not permission to access of people list. </td>
							
						</tr>
						
					<?php } ?>
					
				</tbody>
				
			</table>
			
			
		</div>
		
		<div id="owner" class="tab-pane fade">
			<table class="table zredstyle table-bordered table-striped nomar mobiletable desktop_table" id="vendorpagetop_charge">
				<thead>
					<tr class="txtalighright">
						<th width="20%" style="min-width:130px;"><a href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=name&sortorder='.$sortOrderName);?>" title="Click to Sort By Name" class="jc_black_link" > Name
						</a></th>
						<th width="10%" style="min-width:130px;"><a class="jc_black_link" href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=emailaddress&sortorder='.$sortOrderEmailAddress);?>" title="Click to Sort By Email Address">Email Address</a></th>
						
						<th width="10%" style="min-width:120px;">Type </th>
						<th width="10%" style="min-width:120px;">Balance </th>
						<th width="10%" style="min-width:130px;"><a class="jc_black_link"  href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=phone&sortorder='.$sortOrderNumber);?>" title="Click to Sort By Number">Phone #
							
							<?php if($sortOrderNumber=='asc' &&  $showCursorNumber=='on') { ?>
								
								<i class="fa fa-sort-asc text-right"></i>
								
								<?php } elseif($sortOrderNumber=='desc' &&  $showCursorNumber=='on') { ?>
								
								<i class="fa fa-caret-up"></i>
								
							<?php } ?>
							
						</a></th>
						
					</tr>
					
				</thead>
				
				<tbody>
					
					<?php
						if(check_privileges('people')==true){
							if(isset($ownerREC) && $ownerREC!="") { 
								foreach($ownerREC as $record){
									$People_type = $record['company_role'];
									$emailaddress=$record['EmailAddress'];
									if($record["accountbalcnce"]>0){
									?>
									<tr onclick="rowlink('<?php echo site_url('payments/index?entityid='.$record['EntityID'].'&entity=owner');?>')" style="cursor:pointer">
										<td scope="row" onclick="selectRow('<?php echo $record['PersonID'] ?>')" 
										id="<?php echo $record['PersonID'] ?>"><a href="<?php echo site_url('payments/index?entityid='.$record['EntityID'].'&entity=owner');?>"> <?php echo $record['FirstName'].' '.$record['LastName'];?></a></td>
										<td scope="row" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><?php echo $emailaddress; ?></td>
										
										<td class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><a class="nocolor" href="#" data-toggle="tooltip" title="<?php echo $record['AssignedCompanyRole'];?>"> <?php echo $People_type; ?> </a></td>
										<td scope="row" >$<?php echo number_format($record["accountbalcnce"],2); ?></td>
										<td id="<?php echo $record['PersonID'] ?>" class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')"><?php  if($record['Number']!=""){
											if($record['AreaCode']!=""){
												echo '('.$record['AreaCode'].')-';
											}
											echo $record['Number'];
										}?></td>
										
										
										<input type="hidden" name="PeopleUserID_<?php echo $record['PersonID']?>" id="PeopleUserID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleUserID']?>" >
										
										<input type="hidden" id="PeopleID_<?php echo $record['PersonID']?>"  name="PeopleID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleID']?>" >
										
									</tr>
									
								<?php }} }else { ?>
								
								<tr class="no_data_found">
									
									<td class="text-success" colspan="10" align="center" style="text-align:center">No Records found in database </td>
									
								</tr>
								
						<?php } } else { ?>
						
						<tr class="no_data_found">
							
							<td class="text-success" colspan="11" align="center" style="text-align:center">You have not permission to access of people list. </td>
							
						</tr>
						
					<?php } ?>
					
				</tbody>
				
			</table>
			
			
		</div>
		
		<div id="peoples" class="tab-pane fade">
			<table class="table zredstyle table-bordered table-striped nomar mobiletable desktop_table" id="vendorpagetop_charge">
				<thead>
					<tr class="txtalighright">
						<th width="20%" style="min-width:130px;"><a href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=name&sortorder='.$sortOrderName);?>" title="Click to Sort By Name" class="jc_black_link" > Name
						</a></th>
						<th width="10%" style="min-width:130px;"><a class="jc_black_link" href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=emailaddress&sortorder='.$sortOrderEmailAddress);?>" title="Click to Sort By Email Address">Email Address</a></th>
						
						<th width="10%" style="min-width:120px;">Type </th>
						<th width="10%" style="min-width:120px;">Balance </th>
						<th width="10%" style="min-width:130px;"><a class="jc_black_link"  href="<?php echo site_url('people-management'.$SearchPaging.'&sortfield=phone&sortorder='.$sortOrderNumber);?>" title="Click to Sort By Number">Phone #
							
							<?php if($sortOrderNumber=='asc' &&  $showCursorNumber=='on') { ?>
								
								<i class="fa fa-sort-asc text-right"></i>
								
								<?php } elseif($sortOrderNumber=='desc' &&  $showCursorNumber=='on') { ?>
								
								<i class="fa fa-caret-up"></i>
								
							<?php } ?>
							
						</a></th>
						
					</tr>
					
				</thead>
				
				<tbody>
					
					<?php
						if(check_privileges('people')==true){
							if(isset($peopleREC) && $peopleREC!="") { 
								foreach($peopleREC as $record){
								
									$People_type = $record['company_role'];
									$emailaddress=$record['EmailAddress'];
									if($record["accountbalcnce"]>0){
									?>
									<tr onclick="rowlink('<?php echo site_url('payments/index?entityid='.$record['EntityID'].'&entity=people');?>')" style="cursor:pointer">
										<td scope="row" onclick="selectRow('<?php echo $record['PersonID'] ?>')" 
										id="<?php echo $record['PersonID'] ?>"><a href="<?php echo site_url('payments/index?entityid='.$record['EntityID'].'&entity=people');?>"> <?php echo $record['FirstName'].' '.$record['LastName'];?></a></td>
										<td scope="row" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><?php echo $emailaddress; ?></td>
										
										<td class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>"><a class="nocolor" href="#" data-toggle="tooltip" title="<?php echo $record['AssignedCompanyRole'];?>"> <?php echo $People_type; ?> </a></td>
										<td scope="row" >$<?php echo number_format($record["accountbalcnce"],2); ?></td>
										<td id="<?php echo $record['PersonID'] ?>" class="text-success" onclick="selectRow('<?php echo $record['PersonID'] ?>')"><?php  if($record['Number']!=""){
											if($record['AreaCode']!=""){
												echo '('.$record['AreaCode'].')-';
											}
											echo $record['Number'];
										}?></td>
										
										
										<input type="hidden" name="PeopleUserID_<?php echo $record['PersonID']?>" id="PeopleUserID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleUserID']?>" >
										
										<input type="hidden" id="PeopleID_<?php echo $record['PersonID']?>"  name="PeopleID_<?php echo $record['PersonID']?>" value="<?php echo $record['PeopleID']?>" >
										
									</tr>
									
								<?php }} }else { ?>
								
								<tr class="no_data_found">
									
									<td class="text-success" colspan="10" align="center" style="text-align:center">No Records found in database </td>
									
								</tr>
								
						<?php } } else { ?>
						
						<tr class="no_data_found">
							
							<td class="text-success" colspan="11" align="center" style="text-align:center">You have not permission to access of people list. </td>
							
						</tr>
						
					<?php } ?>
					
				</tbody>
				
			</table>
			
			
		</div>
		
	
	
	
	
	
	</div>
</div>